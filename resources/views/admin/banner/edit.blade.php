@extends("admin.template.layout")

@section('header')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>

        /* Create a custom checkbox */
        .checkmark {
            position: absolute;
            top: 0;
            left: 30px;
            height: 25px;
            width: 25px;
            background-color: #eee;
        }
        
        /* On mouse-over, add a grey background color */
        .container:hover input ~ .checkmark {
            background-color: #ccc;
        }
        
        /* When the checkbox is checked, add a blue background */
        .container input:checked ~ .checkmark {
            background-color: #FFC087;
        }
        
        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }
        
        /* Show the checkmark when checked */
        .container input:checked ~ .checkmark:after {
            display: block;
        }
        
        /* Style the checkmark/indicator */
        .container .checkmark:after {
            left: 9px;
            top: 5px;
            width: 5px;
            height: 10px;
            border: solid #000;
            border-width: 0 2.5px 2.5px 0;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }
        </style>
           
@stop


@section('content')
    <div class="card mb-5">
      
        <div class="card-body">
            <form method="post" action="{{ url('/admin/banner/update') }}" id="admin-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{$banner->id}}">

                
                <div class="row  d-flex justify-content-between align-items-center" >
                <div class="col-md-6 form-group" style="display:none;">
                        <label>Banner Type</label>
                        <select name="banner_type" class="form-control" required>
                            <option> Select</option>
                            <option value="1" @if(!empty($banner->banner_type)) {{$banner->banner_type==1 ? "selected" : null}} @endif >{{banner_type(1)}}</option>
                            <option value="2" @if(!empty($banner->banner_type)) {{$banner->banner_type==2 ? "selected" : null}} @endif >{{banner_type(2)}}</option>
                            <option value="3" @if(!empty($banner->banner_type)) {{$banner->banner_type==3 ? "selected" : null}} @endif >{{banner_type(3)}}</option>
                            <option value="4" @if(!empty($banner->banner_type)) {{$banner->banner_type==4 ? "selected" : null}} @endif >{{banner_type(4)}}</option>
                            <option value="5" @if(!empty($banner->banner_type)) {{$banner->banner_type==5 ? "selected" : null}} @endif >{{banner_type(5)}}</option>
                            <option value="6" @if(!empty($banner->banner_type)) {{$banner->banner_type==6 ? "selected" : null}} @endif >{{banner_type(6)}}</option>
                        </select>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Title</label>
                        <input type="text" name="banner_title" class="form-control jqv-input" value="{{$banner->banner_title}}">
                    </div>

                    
                    <div class="col-md-6 form-group" style="display:none;">
                        <label>URL</label>
                        <input type="url" name="url" class="form-control jqv-input" value="{{$banner->url}}" >
                    </div>
                    

                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="active" class="form-control">
                            <option <?= $banner->active == 1 ? 'selected' : '' ?> value="1">Active</option>
                            <option <?= $banner->active == 0 ? 'selected' : '' ?> value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="col-lg-3" style="display:none;">
                        <label class="container ml-5">Show on Gift Page
                            <input hidden="" name="is_type_gift" type="checkbox" value="1" @if(!empty($banner)) @if($banner->is_type_gift == 1) checked @endif @endif  data-parsley-multiple="is_type_gift">
                            <span class="checkmark"></span>
                        </label>
                       
                    </div>

                    <div class="col-md-6 form-group" id="browse_activity" style="display:none;">
                                                <label class="control-label">Activity</label>
                                                <select class="form-control service_search select2" id="activity_change" data-live-search="true"  name="activity" style="width:100%">
                                                <option value="">Select</option>
                                                @foreach($activityTypes as $value)
                                                 <option value="<?=$value->id?>" @if(!empty($banner->activity)) {{$banner->activity== $value->id ? "selected" : null}} @endif >{{$value->name??''}}</option>
                                                 @endforeach
                                                </select>
                                                <div class="error"></div>
                                            </div>  

                    


                    
               

                    
                                          

                                            <div class="col-md-6 form-group" id="browse_store" style="display:none;">
                                                <label class="control-label">Stores</label>
                                                <select class="form-control select2" data-live-search="true" name="store" id="storelist" style="width:100%">
                                                <option value="">Select</option>
                                               @foreach($vendors as $value)
                                               <option value="{{$value->id}}" @if(!empty($banner->store)) {{$banner->store== $value->id ? "selected" : null}} @endif>{{$value->name}}</option>
                                               @endforeach
                                                </select>
                                                <div class="error"></div>
                                            </div>  

                    <div class="col-md-6 form-group" id="typeselection">
                        <label>Type</label>
                        <select name="applies_to" class="form-control" id="applies_to" >
                           <option value="">Select..</option>
                            <option value="1" selected="" data-show="#browse_category" @if(!empty($banner->type)) {{$banner->type==1 ? "selected" : null}} @endif >Category</option>
                            <option value="2" data-show="#browse_product" @if(!empty($banner->type)) {{$banner->type==2 ? "selected" : null}} @endif >Product</option>
                           </select>
                    </div>

                    <div class="col-md-6 form-group applies_to_select @if(!empty($banner->type)) {{$banner->type==1 ? "selected" : "d-none"}} @endif" id="browse_category"  >
                        <label>Category</label>
                       
                        <select  class="form-control jqv-input product_catd select2" id="categoryselected" data-jqv-required="true"
                            name="category_id" data-role="select2" data-placeholder="Select Categories"
                            data-allow-clear="true" >
                            <option value="">Select</option>
                            @if(isset($category_list) && count($category_list) > 0)

                            @foreach($category_list as $parent_cat_id => $parent_cat_name)
                           
                            
                            
                            <option value="<?php echo $parent_cat_id; ?>" {{!empty($banner->product) && $banner->category == $parent_cat_id ? 'selected' : null;}}>
                                <?php echo str_repeat('&nbsp;', 6) . $parent_cat_name; ?>
                            </option>
                            


                            @endforeach
                            @endif
                        </select>
                    </div>
                    


                    <div class="col-md-6 form-group @if(!empty($banner->type)) {{$banner->type==1 ? "selected" : "d-none"}} @endif" id="browse_product" >
                                                <label class="control-label">Product</label>
                                                <select class="form-control product_search select2" id="product_search"  name="txt_products" style="width:100%">
                                                <option value="">Select</option>
                                                @foreach($products as $prod)
                                                 <option value="<?=$prod->id?>" {{!empty($banner->product) && $banner->product == $prod->id ? 'selected' : null;}}><?=$prod->product_name?></option>
                                                 @endforeach
                                                </select>
                                                <div class="error"></div>
                                            </div>

                       <div class="col-md-6 form-group" id="browse_services" style="display:none;">
                                                <label class="control-label">Services</label>
                                                <div id="service_div_6" style="display:none;">
                                                <select class="form-control service_search select2" id="service_search" data-live-search="true" name="txt_services" style="width:100%">
                                                <option value="">Select</option>
                                                @foreach($services as $ser)
                                                 <option value="<?=$ser->id?>" {{!empty($banner->service) && $banner->service == $ser->id ? 'selected' : null;}} ><?=$ser->name?> {{$ser->companies??''}}</option>
                                                 @endforeach
                                                </select>
                                                </div>
                                                <div id="service_div_1" style="display:none;">
                                                <select class="form-control service_search1 select2" id="service_search1" data-live-search="true" name="txt_services1" style="width:100%">
                                                <option value="">Select</option>
                                                @foreach($services_1 as $ser)
                                                 <option value="<?=$ser->id?>" {{!empty($banner->service) && $banner->service == $ser->id ? 'selected' : null;}} ><?=$ser->name?> {{$ser->companies??''}}</option>
                                                 @endforeach
                                                </select>
                                                </div>
                                                <div id="service_div_4" style="display:none;">
                                                <select class="form-control service_search4 select2" id="service_search4" data-live-search="true" name="txt_services4" style="width:100%">
                                                <option value="">Select</option>
                                                @foreach($services_4 as $ser)
                                                 <option value="<?=$ser->id?>" {{!empty($banner->service) && $banner->service == $ser->id ? 'selected' : null;}} ><?=$ser->name?> {{$ser->companies??''}}</option>
                                                 @endforeach
                                                </select>
                                                </div>
                                                <div class="error"></div>
                                            </div>  


                   
                    <div class="col-md-6 form-group">
                        <label>Upload Banner</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input jqv-input" name="banner"
                                data-role="file-image" data-width="1920" data-height="1079" data-preview="image-preview" data-jqv-required="true" name="upload_image" id="banner">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <small class="text-muted">
                            Upload Image With Dimension 1290X827
                        </small>
                    </div>

                     <div class="col-md-12 form-group offset-md-6" >
                        <img id="image-preview" style="width:192px; height:108px;" class="img-responsive mb-1"  data-image="<?php echo $banner->banner_image;?>" src="<?php echo $banner->banner_image;?>">
                    </div>
                    
                 
                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('script')
    <script>
        App.initFormView();
        $(document).ready(function() {
            $(".select2").select2();
        });
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                timeout: 600000,
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message']);
                        setTimeout(function() {
                            window.location.href = App.siteUrl('/admin/banners');
                        }, 1500);
                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });

        $(document).delegate("#applies_to", "change", function() {
        
        
        var ctid = $('#applies_to').val();
       
        
        if(ctid == 1)
        {
            $("#browse_category").removeClass('d-none');
            $('#browse_product').addClass('d-none');   
        }
        if(ctid == 2)
        {
            
            $("#browse_category").addClass('d-none');
            $('#browse_product').removeClass('d-none');
           
        }
        
        });
        $(function(){
            $("#activity_change").trigger("change");
            $("#applies_to").trigger("change");
});

function show_service_div(ctid){
    if(ctid==4){
        $("#service_div_4").show();
        $("#service_div_1").hide();
        $("#service_div_6").hide();
    }else if(ctid==1){
        $("#service_div_1").show();
        $("#service_div_4").hide();
        $("#service_div_6").hide();
    }else if(ctid==6){
        $("#service_div_6").show();
        $("#service_div_1").hide();
        $("#service_div_4").hide();
    }
}
$('body').off('change', '#activity_change');
$('body').on('change', '#activity_change', function(e) {
    var ctid = $('#activity_change').val();
             if(ctid == 7)
             {
                $('#typeselection').show();
                $('#browse_services').hide();
               // $('#browse_store').show();

                $("#service_search").val("");
             }
             else if(ctid == 6 || ctid == 4 || ctid == 1)
             {
                
                $('#browse_services').show();
                $('#browse_store').hide();
              //  $('#browse_category').hide();
              //  $(".applies_to_select").css("display","none");
              //  $('#browse_product').hide();
                
                $('#applies_to').val('');
                $("#categoryselected").val("");
              //  $('#browse_product').hide();
                show_service_div(ctid);
                
             }
             else
             {
                $('#browse_services').hide();
              //  $('#browse_category').hide();
                
              //  $('#browse_store').show();
              //  $(".applies_to_select").css("display","none");

                $("#service_search").val("");
             }
             $.ajax({
              dataType: "json",
              url: "{{url('admin/banner/get_store')}}/"+ctid,
              success: function(data){
              $("#storelist").empty();
              $("#storelist").append('<option value="">Select..</option>');
              $.each(data, function(index) {
                  let d='';
                  let sl="<?=$banner->store??''?>";
                  if(sl==data[index].id){
                      d=' selected ';
                  }
                  
              $("#storelist").append('<option '+d+' value=' + data[index].id +' >'+data[index].name+'</option>');
              if(ctid == 7)
              {
                  
                //$("select#storelist").val("<?=$banner->store??''?>");
                //$('#storelist').val("<?=$banner->store??''?>");
                //$('#storelist').val("<?=$banner->store??''?>").trigger('change');
              }
              
              });
    }
  })
}); 
$('body').off('change', '#storelist');
$('body').on('change', '#storelist', function(e) {
    $("#applies_to").trigger("change");
  });         
    </script>
@stop
