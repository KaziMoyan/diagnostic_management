(function($) {
    'use strict';
    $(document).ready(function() {
        var sidebar = $('.sidebar');

        function setActiveMenuItem() {
            var currentPath = location.pathname;
            sidebar.find('.nav-item').each(function() {
                var $this = $(this);
                var link = $this.find('a').attr('href');
                if (link && currentPath.includes(link)) {
                    $this.addClass('active');

                    // If this item is inside a collapse, open the collapse
                    var parentCollapse = $this.closest('.collapse');
                    if (parentCollapse.length) {
                        parentCollapse.addClass('show');
                        parentCollapse.parent().addClass('active');
                    }
                } else {
                    $this.removeClass('active');
                }
            });
        }

        // Call the function on page load
        setActiveMenuItem();

        // Handle menu toggle on click
        sidebar.on('click', '.nav-link[data-target]', function(event) {
            event.preventDefault();
            var $this = $(this);
            var targetCollapse = $this.attr('data-target');
            var $target = $(targetCollapse);

            if ($target.hasClass('show')) {
                $target.removeClass('show');
                $this.closest('.nav-item').removeClass('active');
            } else {
                sidebar.find('.collapse.show').removeClass('show');
                sidebar.find('.nav-item.active').removeClass('active');
                $target.addClass('show');
                $this.closest('.nav-item').addClass('active');
            }
        });

        // Optional: Handle window resize to ensure active state remains correct
        $(window).on('resize', function() {
            setActiveMenuItem();
        });
    });
})(jQuery);
