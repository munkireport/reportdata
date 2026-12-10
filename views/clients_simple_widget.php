<?php
?>
<div class="col-lg-4 col-md-6">
    <div class="panel panel-default" id="clients-simple-widget">
        <div class="panel-heading">
            <h3 class="panel-title"><i class="fa fa-laptop"></i>
                <span data-i18n="client.recent_checkins">Recent Check-ins</span>
                <list-link data-url="/show/listing/reportdata/clients"></list-link>
            </h3>
        </div>
        <div class="list-group scroll-box"></div>
    </div>
</div>

<style>
#clients-simple-widget .scroll-box {
    max-height: 307px;
}
</style>

<script>
// Use an immediately invoked function expression to isolate variables
(function() {
    // Track if data is currently loading to prevent duplicate loads
    var isLoading = false;
    var lastLoadTime = 0;
    var MIN_REFRESH_INTERVAL = 5000; // minimum 5 seconds between refreshes
    
    function loadClients() {
        // Don't start a new load if one is in progress or if we loaded recently
        var now = Date.now();
        if (isLoading || (now - lastLoadTime < MIN_REFRESH_INTERVAL)) {
            return;
        }
        
        isLoading = true;
        
        var url = appUrl + '/module/reportdata/get_clients_simple?limit=50';
        var box = $('#clients-simple-widget div.scroll-box');
        
        // Clear the container
        box.empty();
        
        fetch(url)
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(function(data) {
                // Reset loading state
                isLoading = false;
                lastLoadTime = Date.now();
                
                // Check for clients at top level or in msg.clients
                var clients = null;
                if (data.clients && Array.isArray(data.clients)) {
                    clients = data.clients;
                } else if (data.msg && data.msg.clients && Array.isArray(data.msg.clients)) {
                    clients = data.msg.clients;
                }
                
                if (!clients || clients.length === 0) {
                    box.append('<span class="list-group-item">'+i18n.t('no_clients')+'</span>');
                    return;
                }
                
                // Add each client to the list group
                clients.forEach(function(client) {
                    var name = client.computer_name || '';
                    var item = $('<a>')
                        .addClass('list-group-item')
                        .attr('href', appUrl + '/clients/detail/' + client.serial_number + '#tab_summary')
                        .attr('title', name)
                        .append($('<span>').addClass('mr-scrollbox-label').text(name))
                        .append($('<span>').addClass('pull-right').text(moment(client.timestamp * 1000).fromNow()));
                    
                    box.append(item);
                });
            })
            .catch(function(error) {
                // Reset loading state on error
                isLoading = false;
                lastLoadTime = Date.now();
                box.append('<span class="list-group-item">'+i18n.t('error')+'</span>');
            });
    }
    
    // Only set up these handlers once
    $(document).one('appReady', function() {
        loadClients();
        
        // Use namespaced event to avoid duplicate handlers
        $(document).on('appUpdate.clientsSimple', function() {
            loadClients();
        });
        
        // Register the namespaced handler for app updates
        $(document).on('appUpdate', function() {
            $(document).trigger('appUpdate.clientsSimple');
        });
    });
})();
</script> 