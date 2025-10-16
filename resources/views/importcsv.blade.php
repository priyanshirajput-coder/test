<form action="" metho="post" id="uploadForm">
    @csrf
    <input type="file" name="csv_file" id="csv_file" accept=".csv">
    <input type="submit" value="import" id="import">
</form>

<script>
    document.getElementById('uploadForm').addEventListener('submit',function(e){
       e.preventDefault();
        input = document.getElementById('csv_file');
        if(!input.files && input.files.length==0){
            alert('please select csv files.')
        }
        
        formdata = new FormData();
        formdata.append('csv_file',input.files[0])
        fetch("{{ route('import.preview') }}", {
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{csrf_token()}}'},
            
            body: formdata
        }).then(res => res.json()).then(data => {
            console.log('test')
        })

})
</script>