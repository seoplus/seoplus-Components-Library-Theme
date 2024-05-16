<?php
function acf_toggle_flex()
{

?>
    <script type="text/javascript">
        (function($) {
            acf.add_action('load', function($el) {

                let $field = $el.find('.acf-field-flexible-content'); // Get flexible fields
                $field = Array.prototype.slice.call($field); // Convert to array

                $field.forEach(function(container) { // Loop through all fields on the page

                    // Create button
                    let btn                 = document.createElement("a");
                    let describe            = document.createElement("p");
                    btn.innerText           = 'Collapse All/Expand All Toggle';
                    describe.style.cssText  = "font-weight: 700; font-size: 12px; margin: 5px 0px 20px";
                    describe.innerText      = '**First click will always collapse all fields';
                    btn.classList.add('button', 'button-primary', 'toggle-flex-fields');

                    // Prepend button on top of the container
                    container.prepend(describe);
                    container.prepend(btn);
                    

                    // Get toggleable fields
                    const item = container.querySelectorAll(".layout");

                    // Add click event to button
                    let btnClicks = 0;
                    btn.addEventListener('click', function(event) {
                        event.preventDefault();
                        item.forEach(function(item) {
                            if(btnClicks == 0){
                                item.classList.add('-collapsed');
                            } else {
                                item.classList.toggle('-collapsed');
                            }
                        });
                        btnClicks++;
                    });
                });
            });

        })(jQuery);
    </script>
<?php

}

add_action('acf/input/admin_footer', 'acf_toggle_flex');
?>