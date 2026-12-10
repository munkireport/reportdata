<div class="col-lg-4 col-md-6">

	<div class="panel panel-default" id="uptime-widget">

		<div class="panel-heading" data-container="body" data-toggle="tooltip" data-placement="top" data-i18n="[title]machine.uptime.tooltip">

			<h3 class="panel-title"><i class="fa fa-power-off"></i>
			    <span data-i18n="machine.uptime.title"></span>
			    <list-link data-url="/show/listing/reportdata/clients"></list-link>
			</h3>

		</div>

		<div class="panel-body text-center">

			<a tag="twoweeksplus" class="btn btn-danger disabled">
				<span class="bigger-150"> 0 </span><br>
				15 <span data-i18n="date.day_plural"></span> +
			</a>
			<a tag="twoweeks" class="btn btn-warning disabled">
				<span class="bigger-150"> 0 </span><br>
				7 - 15 <span data-i18n="date.day_plural"></span>
			</a>
			<a tag="oneweek" class="btn btn-info disabled">
				<span class="bigger-150"> 0 </span><br>
				1 - 7 <span data-i18n="date.day_plural"></span>
			</a>
			<a tag="oneday" class="btn btn-success disabled">
				<span class="bigger-150"> 0 </span><br>
				< 1 <span data-i18n="date.day"></span>
			</a>

		</div>

	</div><!-- /panel -->

</div><!-- /col -->

<script>
$(document).on('appReady', function(e, lang) {

	$('#uptime-widget .panel-heading').tooltip({
		placement: 'top',
		container: 'body'
	});

	var panelBody = $('#uptime-widget div.panel-body');

	$(document).on('appUpdate', function(e, lang) {

	    $.getJSON( appUrl + '/module/reportdata/getUptimeStats', function( data ) {

	    	if(data.error){
	    		//alert(data.error);
	    		return;
	    	}
			var uptimeList = [
				{tag: 'oneday', search: 'uptime < 1d'},
				{tag: 'oneweek', search: '1d uptime 7d'},
				{tag: 'twoweeks', search: '7d uptime 15d'},
				{tag: 'twoweeksplus', search: 'uptime > 15d'}
			]
			$.each(uptimeList, function(i, item){
				panelBody.find('a[tag="'+item.tag+'"]')
					.attr('href', appUrl + '/show/listing/reportdata/clients#' + item.search)
					.toggleClass('disabled', !data[item.tag])
					.find('span.bigger-150').text(data[item.tag] || 0)
			})

	    });
	});
});

</script>
