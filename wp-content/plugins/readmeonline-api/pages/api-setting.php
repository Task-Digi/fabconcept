<?php
$Api = new Api;
?>
<div class="container-fluid">
	<div class="row" id="readmeonlineApiAct">
    	<div class="col-sm-12">
	    	<h2>Readmeonline api setting</h2>
        </div>
    	<div class="col-sm-8">
        <div class="rmoapi_data_filter">
        	<div class="row">
            	<div class="col-sm-4">
                	<span class="pull-right">Api </span>
                </div>
            	<div class="col-sm-8">
                	<div class="row">
                    	<div class="col-sm-12" data-label>
                            <label>
                                <input hidden type="checkbox" name="api" />
                                Enable readmeonline api
                            </label>
                        </div>
                        <div class="col-sm-12" data-label>
                            <label>
                                <input hidden type="checkbox" name="login" />
                                Remote user login
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                choose users
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        	<div class="row">
            	<div class="col-sm-4">
                	<span class="pull-right">Post</span>
                </div>
            	<div class="col-sm-8">
                	<div class="row">
                    	<div class="col-sm-12" data-label>
                        	<label>
                                <input hidden type="checkbox" name="poe" />
                                Edit
                            </label>
                        </div>
                    	<div class="col-sm-12" data-label>
                        	<label>                        	
                            	<input hidden type="checkbox" name="por" />
                                Read
                            </label>
                            <input type="hidden" name="cuser" value="<?=get_current_user_id()?>" />
                            <input type="hidden" name="cuserHash" value="<?=md5(get_current_user_id().'1254')?>" />
                        </div>
                    </div>
                </div>
            </div>
        	<div class="row">
            	<div class="col-sm-4">
                	<span class="pull-right">Page</span>
                </div>
            	<div class="col-sm-8">
                	<div class="row">
                    	<div class="col-sm-12" data-label>
                            <label>
                                <input hidden type="checkbox" name="pge" />
                                Edit
                            </label>
                        </div>
                    	<div class="col-sm-12" data-label>                                       	
                            <label>
                                <input hidden type="checkbox" name="pgr" />
                                Read
                            </label>
                        </div>
                    </div>
                </div>
            </div> 
      	</div>
        <div class="row">
	        <h2>Genarate api key</h2>
        </div>
        <div class="row">
        	<div class="col-sm-12">
                <form method="post" action="" id="gnApi"> 
                    <div class=" row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-default">
                                Genarate
                            </button>
                        </div>
                    </div>
                </form>
			</div>     
        </div>     
           	<div class="row">
<ul class="col-sm-12 allApiKeys">
    <?php
	$keys = $Api->allKeys();
	if($keys):
	
foreach($keys as $key => $value):
$uniq = uniqid();
?>
    <li class="row" data-child="<?=$uniq?>">
        <div class="col-sm-12">
        	<?=print_r($value);?>
            <div class="input-group">
                <div class="input-group-prepend">
                	<span class="input-group-text">
                    	<input data-parent="<?=$uniq?>" data-id="<?=$value->rmoapi_auto?>" type="checkbox" <?=$value->rmoapi_status == "active" ? "checked":""?> name="status"/>
                    </span>
                </div>
                <input type="text" data-key value="<?=$value->rmoapi_key?>" class="form-control" name="key">
                <input type="hidden" data-key value="<?=$value->rmoapi_auto?>" class="form-control" name="auto">
                <div class="input-group-append">
                	<button data-copy class="input-group-text">
                    	<span class="glyphicon glyphicon-duplicate">Copy</span>
                    </button>
                </div>
            </div>
        </div>
    </li>
<?php	
endforeach;

	endif;
	?>
</ul>
<div class="row gnApi" style="display:none">
	<li class="row" data-child="">
        <div class="col-sm-12">
            <div class="input-group">
                <div class="input-group-prepend">
                	<span class="input-group-text">
                    	<input data-parent="" data-id="" type="checkbox" checked name="status"/>
                    </span>
                </div>
                <input type="text" data-key value="" class="form-control" name="key">
            </div>
        </div>
    </li>
</div>
            </div>
        </div>
    	<div class="col-sm-4"></div>
    </div>
    <script>
	$ = jQuery;
	$(function() {
		
		$('.allApiKeys').delegate('[data-key]','focus',function(e) {
			$(this).select();
			document.execCommand("copy");
		});
		
		$('.allApiKeys').delegate('[data-copy]','click',function(e) {
			$(this).select();
			document.execCommand("copy");
		});
		
		$('.allApiKeys').delegate('input[type="checkbox"]','click',function(e) {
			var it = $(this);
			var data = $('[data-child="'+it.data('parent')+'"]').find('input').serializeArray();
			$.post('<?=RMODIR?>/ajax/actDeactKey.php',data,function(res) {
				
				console.log(res);
			});
            console.log(data);
        });
		
		$('#gnApi').submit(function(e) {
			var data = $('.rmoapi_data_filter').find('input').serializeArray();
			
			$.post('<?=RMODIR?>/ajax/generate.php',data,function(res) {
				
				console.log(res);
			});
            return false;
        });
		
		$('#readmeonlineApiAct [data-label]label').click(function(e) {
			console.log($(this));
            $(this).toggleClass('activated');
        });
	});
	</script>
</div>