<style>
    .dropzone .dz-preview .dz-image {
        width: 400px;
        height: auto;

    }

    .dz-image img {
        width: 100%;
        height: 100%;
    }

    .dropzone.dz-started .dz-message {
        display: block !important;
    }

    .dropzone {
        border: 2px dashed #028AF4 !important;


    }
</style>
<div id="content" class="main-content">
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing" id="cancel-row">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <h5 class="mt-2">Bukti Potong <b>{{$repayment->code}}</b></h5>
                        </div>

                    </div>
                    <div>
                        <div id="photo_bupot" class="fallback dropzone">
                            <input id="type_bupot_vendor" name="type" type="hidden" value="bupot_vendor">
                            <input id="photoable_bupot_vendor_id" name="photoable_id" type="hidden"
                                value="{{$repayment->id}}">
                        </div>

                        <div class="container-fluid">
                            <div class="row align-items-center align-self-center justify-content-around"
                                id="photo_bupot_show">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-5">
                        <hr class="bg-success">
                    </div>
                    <div class="form-group text-right">
                        <a href="{{ url('purchase') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    $(function() {
		getPicture();
    });

    function getPicture(){
        $.ajax({
            url: '{{url("purchase/get_picture")}}',
            type: 'GET',
            dataType: 'json',
            previewsContainer: '#preview',
            data:{
                type: $('#type_bupot_vendor').val(),
                photoable_id: $('#photoable_bupot_vendor_id').val()
            },
            success: function(data){
                loadingClose('body');
                $.each(data, function (key, value) {
                    var file = {name: value.name, size: value.size};
                    // myDropzone.options.addedfile.call(myDropzone, file);
                    // myDropzone.options.thumbnail.call(myDropzone, file, value.path);
                    // myDropzone.emit("complete", file);
                    // $("img").attr('id', value.name);

                
                    $("#photo_bupot_show").append(
                    `<div class="col-sm-6 col-md-3 mt-5 mb-5 text-center">
                        <a href="`+value.path+`" data-lightbox="`+value.path+`" data-title="">
                        <img src="`+value.path+`" style="width:300px; height:450px;" class="img-fluid img-thumbnail">
                        </a>' 
                        <button type="button" onclick="deletePicture('`+value.name+`')" name="`+value.name+`" class="btn btn-danger btn-sm mt-3" id="btn-delete-picture">
                        <i class="bi bi-trash-fill"></i>
                        </button>
                    </div>`);
            
                });
            }
        });
    }

    function deletePicture(name){ 
    swal({
            title: 'Anda yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan lagi.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal!',
            reverseButtons: true,
            padding: '2em'
        }).then(function(result) {
            if(result.value) {
        $.ajax({
                headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                type: 'POST',
                url: '{{url("purchase/destroy_picture")}}',
                data: {   
                    type: $('#type_bupot_vendor').val(),
                    filename: name
                },
                beforeSend: function() {
                    loadingOpen('body');
                },
                success: function (data){
                    loadingClose('body');
                    $( "#photo_bupot_show" ).empty();
                    getPicture()
                    notif(data.success +" File has been successfully removed!", '#198754');
                },
                error: function(e) {
                    notif('Server Error!', '#DC3545');
                }});
            }
        });
    }

    $("div#photo_bupot").dropzone({
                url: '{{url("purchase/add_picture")}}',
                paramName:"file",
                maxFilesize: 4,
                acceptedFiles: ".jpeg,.jpg,.png",
                addRemoveLinks: true,
                method: 'POST',
                enctype: 'multipart/form-data',
                timeout: 50000,
                params: {
                    type: $('#type_bupot_vendor').val(),
                    photoable_id: $('#photoable_bupot_vendor_id').val()

                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
        
                init:function() {
        
                    // Get images
                    var myDropzone = this;
                    myDropzone.on("complete", function (file) {
                        loadingOpen('body');
                        loadingClose('body');
                        $( "#photo_bupot_show" ).empty();
                        getPicture()
                    });
                
                
                },
                removedfile: function(file) 
                {
                    if (this.options.dictRemoveFile) {
                    return Dropzone.confirm("Are You Sure to "+this.options.dictRemoveFile, function() {
                        if(file.previewElement.id != ""){
                            var name = file.previewElement.id;
                        }else{
                            var name = file.name;
                        }
                
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                            type: 'POST',
                            url: '{{url("purchase/destroy_picture")}}',
                            data: {filename: name},
                            success: function (data){
                                notif(data.success +" File has been successfully removed!", '#198754');
                            },
                            error: function(e) {
                                notif('Server Error!', '#DC3545');
                            }});
                            var fileRef;
                            return (fileRef = file.previewElement) != null ? 
                            fileRef.parentNode.removeChild(file.previewElement) : void 0;
                    });
                    }		
                },
        
                success: function(file, response) 
                {
                    file.previewElement.id = response.success;
        
                    var olddatadzname = file.previewElement.querySelector("[data-dz-name]");   
                    file.previewElement.querySelector("img").alt = response.success;
                    olddatadzname.innerHTML = response.success;
                },
                error: function(file, response)
                {
                if($.type(response) === "string")
                        var message = response; //dropzone sends it's own error messages in string
                    else
                        var message = response.message;
                    file.previewElement.classList.add("dz-error");
                    _ref = file.previewElement.querySelectorAll("[data-dz-errormessage]");
                    _results = [];
                    for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                        node = _ref[_i];
                        _results.push(node.textContent = message);
                    }
                    return _results;
                }
            });
		
</script>