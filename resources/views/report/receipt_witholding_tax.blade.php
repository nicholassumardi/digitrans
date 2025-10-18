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
                            <h5 class="mt-2">Bukti Potong <b>{{$receipt->code}}</b></h5>
                        </div>

                    </div>
                    <div>
                        <div>
                            <input id="type_bupot_customer" name="type" type="hidden" value="bupot_customer">
                            <input id="photoable_bupot_customer_id" name="photoable_id" type="hidden"
                                value="{{$receipt->id}}">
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
                        <a href="{{ url('report/receipt') }}" class="btn btn-secondary">Kembali</a>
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
            url: '{{url("sales/receipt/get_picture")}}',
            type: 'GET',
            dataType: 'json',
            previewsContainer: '#preview',
            data:{
                type: $('#type_bupot_customer').val(),
                photoable_id: $('#photoable_bupot_customer_id').val()
            },
            success: function(data){
                loadingClose('body');
                $.each(data, function (key, value) {
                    $("#photo_bupot_show").append(
                    `<div class="col-sm-6 col-md-3 mt-5 mb-5 text-center">
                        <a href="`+value.path+`" data-lightbox="`+value.path+`" data-title="">
                        <img src="`+value.path+`" style="width:300px; height:450px;" class="img-fluid img-thumbnail">
                        </a>' 
                    </div>`);
            
                });
            }
        });
    }

		
</script>