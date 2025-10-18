$(function () {
    $('.select2').select2({
        placeholder: '-- Pilih --'
    });

    $('.select2-modal').select2({
        placeholder: '-- Pilih --',
        dropdownParent: $('#form_modal')
    });

    $('.number').number(true);
});

lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true
});

function loadingOpen(selector) {
    $(selector).waitMe({
        effect: 'ios',
        text: 'Mohon Tunggu ...',
        bg: 'rgba(255,255,255,0.7)',
        color: '#000',
        waitTime: -1,
        textPos: 'vertical'
    });
}

function loadingClose(selector) {
    $(selector).waitMe('hide');
}

function notif(text, background) {
    Snackbar.show({
        text: text,
        pos: 'top-center',
        actionTextColor: '#fff',
        backgroundColor: background
    });
}

function select2ServerSide(selector, endpoint, dropdown_parent = '') {
    if (dropdown_parent) {
        var dropdown = $(dropdown_parent);
    } else {
        var dropdown = '';
    }

    $(selector).select2({
        placeholder: '-- Pilih --',
        minimumInputLength: 3,
        allowClear: true,
        cache: true,
        dropdownParent: dropdown,
        ajax: {
            url: endpoint,
            type: 'POST',
            dataType: 'JSON',
            delay: 250,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function (params) {
                return {
                    search: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.items
                }
            }
        }
    });
}

function previewImage(event, selector_img, selector_href) {
    if (event.files && event.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $(selector_href).attr('href', e.target.result);
            $(selector_img).attr('src', e.target.result);
        }

        reader.readAsDataURL(event.files[0]);
    }
}

var swalInit = swal.mixin({
    buttonsStyling: false,
    confirmButtonClass: 'btn btn-primary',
    cancelButtonClass: 'btn btn-light'
});

function formatRupiah(angka) {
    var number_string = angka.value.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    //angka.value = 'IDR ' + rupiah;
    angka.value = rupiah;
}

function getNotification() {
    $.ajax({
        url: 'getNotification',
        type: 'POST',
        dataType: 'JSON',
        data: {},
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {

        },
        success: function (response) {
            if (response.status == '200') {
                Push.create(response.title, {
                    body: response.message,
                    icon: '',
                    link: 'admin/login',
                    onClick: function () {
                        window.focus();
                        this.close();
                    },
                    vibrate: [200, 100, 200, 100, 200, 100, 200]
                });
                $('#notification-counter').find('.badge').text(response.counter);
                if (response.data.length > 0) {
                    $.each(response.data, function (i, val) {
                        $('.notification-menu').append(
                            `<li>
                                <img class="avatar" src="https://s3.amazonaws.com/codecademy-content/projects/2/feedster/wr2.svg">
                                <h3>`+val.username+`</h3>
                                <p>`+val.date+`</p>
                                <p>`+val.logs+`</p>
                            </li>`
                        );
                    });
                }
            }
        },
        error: function () {

        }
    });
}

function updateSeenNotification() {
    $.ajax({
        url: 'update_seen_notification',
        type: 'POST',
        dataType: 'JSON',
        data: {},
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {

        },
        success: function (response) {
            if (response.status == '200') {
                 $('#notification-counter').find('.badge').text(response.counter);
            }
        },
        error: function () {

        }
    });
}

var main = function () {
    $('.notif').click(function () {
        $('.notification-menu').toggle();
        updateSeenNotification();
    });
    
};
$(document).ready(main); 