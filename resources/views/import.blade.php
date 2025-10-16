
<form id="uploadForm" enctype="multipart/form-data">
    @csrf
    <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
    <button type="submit">Upload</button>
</form>
<style>
#mappingModal {
    position: fixed;
    top: 10%;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    border: 1px solid #ccc;
    padding: 20px;
    z-index: 1000;
    width: 400px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
</style>

<div id="mappingModal" style="display:none;">
    <form id="mappingForm">
        <div id="mappingFields"></div>
        <button type="submit">Import</button>
    </form>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const fileInput = document.getElementById('csv_file');
    const formData = new FormData();
    formData.append('csv_file', fileInput.files[0]);

    fetch("{{ route('import.preview') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const dbColumns = ['name', 'age', 'salary', 'entry_date'];
        const csvHeaders = data.headers;
        const container = document.getElementById('mappingFields');
        container.innerHTML = '';

        dbColumns.forEach(dbCol => {
            const label = document.createElement('label');
            label.innerText = `${dbCol}`;
            const select = document.createElement('select');
            select.name = `mapping[${dbCol}]`;

            csvHeaders.forEach(header => {
                const option = document.createElement('option');
                option.value = header;
                option.text = header;
                select.appendChild(option);
            });

            container.appendChild(label);
            container.appendChild(select);
            container.appendChild(document.createElement('br'));
        });

        // Save file path temporarily if needed
        localStorage.setItem('csv_temp_path', data.temp_path);

        document.getElementById('mappingModal').style.display = 'block';
    });
});

document.getElementById('mappingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('csv_temp_path', localStorage.getItem('csv_temp_path'));

    fetch("{{ route('import.process') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    })
    .then(res => res.text())
    .then(msg => alert(msg));
});
</script>
