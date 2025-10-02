<!-- resources/views/product_upload.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV & Image Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #dropzone {
            border: 2px dashed #6c757d;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s, background-color 0.3s;
        }
        #dropzone.dragover {
            border-color: #0d6efd;
            background-color: #e7f1ff;
        }
        #fileQueue li {
            padding: 0.5rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            transition: background-color 0.3s;
        }
        #fileQueue li:hover {
            background-color: #e9ecef;
        }
        .progress-bar-custom {
            background-color: #d1fae5;
            border-radius: 0.25rem;
            flex: 1;
            margin-left: 0.5rem;
            overflow: hidden;
        }
        .progress-fill-custom {
            background-color: #198754;
            height: 0.5rem;
            width: 0;
            transition: width 0.3s;
        }
        img.thumbnail {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 0.25rem;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container bg-white p-4 rounded shadow">
    <h1 class="mb-4">Product Bulk Upload</h1>

    <!-- CSV Upload -->
    <div class="mb-4">
        <label class="form-label">CSV File</label>
        <input type="file" id="csvFile" class="form-control mb-2">
        <button id="importCsv" class="btn btn-primary">Import CSV</button>
    </div>

    <hr class="my-4">

    <!-- Image Drag & Drop Upload -->
    <div>
        <label class="form-label">Product Images</label>
        <div id="dropzone" class="mb-3">
            Drag & drop images here or click to select
            <input type="file" id="fileInput" multiple hidden>
        </div>

        <ul id="fileQueue" class="list-unstyled mb-3"></ul>
        <button id="startUpload" class="btn btn-success">Start Upload</button>
    </div>
</div>

<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const fileQueue = document.getElementById('fileQueue');
    const startUpload = document.getElementById('startUpload');
    let queue = [];

    dropzone.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', (e) => addFiles(e.target.files));
    dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('dragover'); });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
    dropzone.addEventListener('drop', (e) => { e.preventDefault(); dropzone.classList.remove('dragover'); addFiles(e.dataTransfer.files); });

    function addFiles(files) {
        for (const file of files) {
            queue.push({ file, progress: 0 });
            const li = document.createElement('li');
            li.dataset.filename = file.name;
            li.classList.add('d-flex', 'align-items-center', 'mb-2');

            const nameSpan = document.createElement('span');
            nameSpan.textContent = file.name;

            const progressBar = document.createElement('div');
            progressBar.classList.add('progress-bar-custom');
            const progressFill = document.createElement('div');
            progressFill.classList.add('progress-fill-custom');
            progressBar.appendChild(progressFill);

            li.appendChild(nameSpan);
            li.appendChild(progressBar);
            fileQueue.appendChild(li);
        }
    }

    startUpload.addEventListener('click', () => uploadNext());

    async function uploadNext() {
        if (queue.length === 0) return alert('Queue is empty');
        const item = queue.shift();
        await uploadFile(item.file);
        uploadNext();
    }

    async function uploadFile(file) {
        const chunkSize = 1024 * 256;
        const totalChunks = Math.ceil(file.size / chunkSize);
        let uploadId = null;

        for (let i = 0; i < totalChunks; i++) {
            const chunk = file.slice(i * chunkSize, (i + 1) * chunkSize);
            // console.log('Uploading chunk', i + 1, 'of', totalChunks, 'for file', file.name);
            // Convert chunk to base64
            const base64Chunk = await toBase64(chunk);
            const checksum = await sha256(base64Chunk);

            const res = await fetch('/api/uploads/chunk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ upload_id: uploadId, chunk_index: i, total_chunks: totalChunks, checksum, data: base64Chunk })
            });

            if (!res.ok) throw new Error('Chunk upload failed');
            const data = await res.json();
            uploadId = data.upload_id || uploadId;
            updateProgress(file.name, Math.round(((i + 1) / totalChunks) * 100));
        }

        const fullChecksum = await computeFileSha256(file);
        const completeRes = await fetch(`/api/uploads/${uploadId}/complete`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ checksum: fullChecksum })
        });

        if (!completeRes.ok) throw new Error('Finalize failed');

        const reader = new FileReader();
        reader.onload = e => {
            const li = [...fileQueue.children].find(li => li.dataset.filename === file.name);
            if (li) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('thumbnail');
                li.appendChild(img);
            }
        };
        reader.readAsDataURL(file);
    }

    function updateProgress(name, percent) {
        const li = [...fileQueue.children].find(li => li.dataset.filename === name);
        if (li) {
            const progressFill = li.querySelector('.progress-fill-custom');
            if (progressFill) progressFill.style.width = percent + '%';
        }
    }

    function toBase64(blob) {
        return new Promise(resolve => { const reader = new FileReader(); reader.onload = () => resolve(reader.result.split(',')[1]); reader.readAsDataURL(blob); });
    }
    async function sha256(str) { const hashBuffer = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(str)); return Array.from(new Uint8Array(hashBuffer)).map(b => b.toString(16).padStart(2,'0')).join(''); }
    async function computeFileSha256(file) { const buffer = await file.arrayBuffer(); const hashBuf = await crypto.subtle.digest('SHA-256', buffer); return Array.from(new Uint8Array(hashBuf)).map(b => b.toString(16).padStart(2,'0')).join(''); }

    document.getElementById('importCsv').addEventListener('click', async () => {
        const file = document.getElementById('csvFile').files[0];
        if (!file) return alert('Select a CSV file first');

        const formData = new FormData();
        formData.append('file', file);

        const res = await fetch('/api/products/import', { method: 'POST', body: formData });
        const result = await res.json();
        alert('Import Summary:\n' + JSON.stringify(result, null, 2));
    });
    
</script>
</body>
</html>