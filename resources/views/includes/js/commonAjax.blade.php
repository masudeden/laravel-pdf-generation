{{-- common ajax all function --}}
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
        $(".js-source-states").select2();
    });
    // create Upazila
    $(document).on('click', '.create-upazila, .create-present-upazila', function(e) {
        e.preventDefault();
        var districtType = $(this).data('type-id');
        var districtId; // Declare districtId outside the if-else block

        if (districtType === 'permanent') {
            districtId = $('#districtId').val(); // Assign value if condition is true
        } else if (districtType === 'present') {
            districtId = $('#districtIdp').val(); // Otherwise, assign different value
        }

        $.ajax({
            url: "{{ URL::to('upazila/createModal') }}",
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId,
                district_type: districtType,
            },
            success: function(response) {
                $('#upazilaModalShow').html(response.html); // load here
                $(".js-source-states").select2();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        });
    });

    // save Upazila
    $(document).on("click", "#saveUpazila", function() {

        $("#saveUpazila").prop('disabled', true);
        var formData = new FormData($('#createUpazila')[0]);

        $.ajax({
            url: "{{ route('upazila.store') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (res.districtType === 'permanent') {
                    $('#upazilaId').html(res.upazilaList).trigger('change');
                } else if (res.districtType === 'present') {
                    $('#upazilaIdp').html(res.upazilaList).trigger('change');
                }
                $(".js-source-states").select2();
                toastr.success(res, res.message, options);
                // Close the modal
                $('#createUpazilaModal').modal('hide');
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                $("#saveUpazila").prop('disabled', false);
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // create union
    $(document).on('click', '.create-union, .create-present-union', function(e) {
        e.preventDefault();

        var unionType = $(this).data('type-id');
        var upazilaId, districtId;

        if (unionType === 'permanent') {
            upazilaId = $('#upazilaId').val();
            districtId = $('#districtId').val();
        } else if (unionType === 'present') {
            upazilaId = $('#upazilaIdp').val();
            districtId = $('#districtIdp').val();
        }

        $.ajax({
            url: "{{ URL::to('union/createModal') }}",
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                upazila_id: upazilaId,
                district_id: districtId,
                union_type: unionType,
            },
            success: function(response) {
                $('#unionModalShow').html(response.html); // load here
                $(".js-source-states").select2();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    var i = 0;
                    var firstId = 0
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                        i++;
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else {
                    if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, options);
                    }
                }
            }
        });
    });

    // save union
    $(document).on("click", "#saveUnion", function() {

        $("#saveUnion").prop('disabled', true);
        var formData = new FormData($('#createUnion')[0]);

        $.ajax({
            url: "{{ route('union.store') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (res.unionType === 'permanent') {
                    $('#unionId').html(res.unionList).trigger('change');
                } else if (res.unionType === 'present') {
                    $('#unionIdp').html(res.unionList).trigger('change');
                }
                toastr.success(res, res.message, options);
                // Close the modal
                $('#createUnionModal').modal('hide');
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                $("#saveUnion").prop('disabled', false);
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // create ward
    $(document).on('click', '.create-ward, .create-present-ward', function(e) {
        e.preventDefault();
        var wardType = $(this).data('type-id');

        if (wardType === 'permanent') {
            districtId = $('#districtId').val();
            upazilaId = $('#upazilaId').val();
            unionId = $('#unionId').val();
            pourashavaId = $('#pourashavaId').val();
            cityCorporationId = $('#cityCorporationId').val();
            thanaId = $('#thanaId').val();
        } else if (wardType === 'present') {
            districtId = $('#districtIdp').val();
            cityCorporationId = $('#cityCorporationIdp').val();
            upazilaId = $('#upazilaIdp').val();
            thanaId = $('#thanaIdp').val();
            pourashavaId = $('#pourashavaIdp').val();
            unionId = $('#unionIdp').val();
        }

        if (unionId) {
            var url = "{{ URL::to('union-to-ward/createModal') }}";
        } else if (cityCorporationId) {
            var url = "{{ URL::to('city-corporation-to-ward/createModal') }}";
        } else if (pourashavaId) {
            var url = "{{ URL::to('pourashava-to-ward/createModal') }}";
        }else{
            toastr.error("Please select Union, City Corporation, or Pourashava before proceeding!", "Alert");
            return false;
        }

        $.ajax({
            url: url,
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId,
                upazila_id: upazilaId,
                union_id: unionId,
                city_corporation_id: cityCorporationId,
                thana_id: thanaId,
                pourashava_id: pourashavaId,
            },
            success: function(response) {
                $('#wardModalShow').html(response.html); // load here
                $(".js-source-states").select2();
                if (unionId) {
                    if (wardType === "present") {
                        $('#unionIdp').trigger('change', {
                            'types': wardType
                        });
                    } else if (wardType === "permanent") {
                        $('#unionId').trigger('change', {
                            'types': wardType
                        });
                    }

                } else if (cityCorporationId) {
                    if (wardType === "present") {
                        $('#thanaIdp').trigger('change', {
                            'types': wardType
                        });
                    } else if (wardType === "permanent") {
                        $('#thanaId').trigger('change', {
                            'types': wardType
                        });
                    }

                } else if (pourashavaId) {
                    if (wardType === "present") {
                        $('#pourashavaIdp').trigger('change', {
                            'types': wardType
                        });
                    } else if (wardType === "permanent") {
                        $('#pourashavaId').trigger('change', {
                            'types': wardType
                        });
                    }
                }
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        });
    });

    /* Load union */
    $(document).on("change", "#unionId, #unionIdp", function(event, data) {

        var type = data?.types || '';
        if (type === "present") {
            var unionId = $("#unionIdp").val();
        } else if (type === "permanent") {
            var unionId = $("#unionId").val();
        }

        if (unionId == '') {
            $('#showWard').empty()
            $('.preview-section').css({
                'display': 'none'
            });
            return false;
        }
        $.ajax({
            url: "{{ URL::to('union-to-ward/get-ward') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                union_id: unionId,
                type: type,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.preview-section').css('display', 'block');
                $('#showWard').css('display', 'block');
                $('#showWard').html(res.html);
                $('#showData').html(res.prevWardlist);
                $('.tooltips').tooltip();
                $(".js-source-states").select2();
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // create city corporation
    $(document).on('click', '.create-city-corporation, .create-present-city-corporation', function(
        e) {
        e.preventDefault();
        var cityCorporationType = $(this).data('type-id');
        var districtId;

        if (cityCorporationType === 'permanent') {
            districtId = $('#districtId').val();
        } else if (cityCorporationType === 'present') {
            districtId = $('#districtIdp').val();
        }

        $.ajax({
            url: "{{ URL::to('city-corporation/createModal') }}",
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId,
                city_corporation_type: cityCorporationType,
            },

            success: function(response) {
                $('#cityCorporationModalShow').html(response.html); // load here
                $(".js-source-states").select2();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    var i = 0;
                    var firstId = 0
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                        i++;
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else {
                    if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, options);
                    }
                }
            }
        });
    });

    // save create City Corporation 
    $(document).on("click", "#saveCityCorporation", function() {

        $("#saveCityCorporation").prop('disabled', true);
        var formData = new FormData($('#createCityCorporation')[0]);

        $.ajax({
            url: "{{ route('city-corporation.store') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (res.cityCorporationType === 'permanent') {
                    $('#cityCorporationId').html(res.cityCorporationList)
                        .trigger('change');
                } else if (res.cityCorporationType === 'present') {
                    $('#cityCorporationIdp').html(res.cityCorporationList)
                        .trigger('change');
                }
                toastr.success(res, res.message, options);
                // Close the modal
                $('#createCityCorporationModal').modal('hide');
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                $("#saveCityCorporation").prop('disabled', false);
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // create city corporation to thana
    $(document).on('click', '.create-thana, .create-present-thana', function(e) {
        e.preventDefault();
        var thanaType = $(this).data('type-id');
        var districtId, cityCorporationId;

        if (thanaType === 'permanent') {
            districtId = $('#districtId').val();
            cityCorporationId = $('#cityCorporationId').val();
        } else if (thanaType === 'present') {
            districtId = $('#districtIdp').val();
            cityCorporationId = $('#cityCorporationIdp').val();
        }

        $.ajax({
            url: "{{ URL::to('city-corporation-to-thana/createModal') }}",
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId,
                city_corporation_id: cityCorporationId,
                thana_type: thanaType,
            },
            success: function(response) {
                $('#thanaModalShow').html(response.html); // load here
                $(".js-source-states").select2();
                if (thanaType === 'present') {
                    $('#cityCorporationIdp').trigger('change', {
                        'types': thanaType
                    });
                } else if (thanaType === 'permanent') {
                    $('#cityCorporationId').trigger('change', {
                        'types': thanaType
                    });
                }
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    var i = 0;
                    var firstId = 0
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                        i++;
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else {
                    if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, options);
                    }
                }
            }
        });
    });

    /* Load thana */
    $(document).on("change", "#cityCorporationId, #cityCorporationIdp", function(event, data) {

        var type = data?.types || '';
        if (type === "present") {
            var cityCorporationId = $("#cityCorporationIdp").val();
            var districtId = $("#districtIdp").val();
        } else if (type === "permanent") {
            var cityCorporationId = $("#cityCorporationId").val();
            var districtId = $("#districtId").val();
        }

        if (cityCorporationId == '') {
            $('.preview-section, #showWard').css({
                'display': 'none'
            });
            return false;
        }
        $.ajax({
            url: "{{ URL::to('city-corporation-to-thana/get-thana') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                city_corporation_id: cityCorporationId,
                district_id: districtId,
                type: type,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.preview-section').css('display', 'block');
                $('#showWard').css('display', 'block');
                $('#showWard').html(res.html);
                $('#showData').html(res.prevThanalist);
                $('.tooltips').tooltip();
                $(".js-source-states").select2();
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        });
    });

    /* Load Thana to ward */
    $(document).on("change", "#thanaId, #thanaIdp", function(event, data) {

        var type = data?.types || '';

        if (type === "present") {
            var thanaId = $("#thanaIdp").val();
        } else if (type === "permanent") {
            var thanaId = $("#thanaId").val();
        }

        if (thanaId == '') {
            $('.preview-section, #showWard').css({
                'display': 'none'
            });
            return false;
        }

        $.ajax({
            url: "{{ URL::to('city-corporation-to-ward/get-ward') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                thana_id: thanaId,
                type: type,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.preview-section').css('display', 'block');
                $('#showWard').css('display', 'block');
                $('#showWard').html(res.html);
                $('#showData').html(res.prevWardlist);
                $('.tooltips').tooltip();
                $(".js-source-states").select2();
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // create pourashava
    $(document).on('click', '.create-pourashava, .create-present-pourashava', function(e) {
        e.preventDefault();

        var upazilaId;
        var pourashavaType = $(this).data('type-id');
        districtId = $('#districtId').val();;

        if (pourashavaType === 'permanent') {
            upazilaId = $('#upazilaId').val();;
        } else if (pourashavaType === 'present') {
            upazilaId = $('#upazilaIdp').val();
        }

        $.ajax({
            url: "{{ URL::to('pourashava/createModal') }}",
            type: "POST",
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId,
                upazila_id: upazilaId,
                pourashava_type: pourashavaType,
            },

            success: function(response) {
                $('#PourashavaModalShow').html(response.html); // load here
                $(".js-source-states").select2();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    var i = 0;
                    var firstId = 0
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                        i++;
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else {
                    if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, options);
                    }
                }
            }
        });
    });

    // save pourashava
    $(document).on("click", "#savePourashava", function() {

        $("#savePourashava").prop('disabled', true);
        var formData = new FormData($('#createPourashava')[0]);

        $.ajax({
            url: "{{ route('pourashava.store') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (res.pourashavaType === 'permanent') {
                    $('#pourashavaId').html(res.pourashavaList).trigger(
                        'change');
                } else if (res.pourashavaType === 'present') {
                    $('#pourashavaIdp').html(res.pourashavaList).trigger(
                        'change');
                }
                toastr.success(res, res.message, options);
                // Close the modal
                $('#createPourashavaModal').modal('hide');
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                $("#savePourashava").prop('disabled', false);
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });

    // Load pourashava to ward
    $(document).on("change", "#pourashavaId, #pourashavaIdp", function(event, data) {

        var type = data?.types || '';
        if (type === "present") {
            var pourashavaId = $("#pourashavaIdp").val();
        } else if (type === "permanent") {
            var pourashavaId = $("#pourashavaId").val();
        }

        if (pourashavaId == '') {
            $('#showWard').empty()
            $('.preview-section, #showWard').css({
                'display': 'none'
            });
            return false;
        }
        $.ajax({
            url: "{{ URL::to('pourashava-to-ward/get-ward') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                pourashava_id: pourashavaId,
                type: type,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.preview-section').css('display', 'block');
                $('#showWard').css('display', 'block');
                $('#showWard').html(res.html);
                $('#showData').html(res.prevWardlist);
                $('.tooltips').tooltip();
                $(".js-source-states").select2();
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, '', options);
                } else {
                    toastr.error('Error', 'Something went wrong', options);
                }
                App.unblockUI();
            }
        }); //ajax
    });
</script>
