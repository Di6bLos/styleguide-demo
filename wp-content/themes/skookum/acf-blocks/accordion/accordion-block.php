<?php
/**
 * Demo
 */

// Create class attribute allowing for custom className.
$className = 'accordion';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}

// Grab fields, make variables with the field name using underscores.
$accordion_title = get_field( 'accordion_title' );
$accordion_body  = get_field( 'accordion_body' );

?>


<div class="<?php echo esc_attr( $className ); ?>">

    <div class="wrapper">

        <div class="accordion-item">
            <div class="accordion-header"><?php echo esc_html( $accordion_title ); ?></div>
            <div class="accordion-content">
                <p><?php echo esc_html( $accordion_body ); ?></p>
            </div>
        </div>

    </div>

</div> <!-- end className -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var acc = document.querySelectorAll('.<?php echo esc_attr( $className ); ?> .accordion-item');
        var i;
        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function () {
                /* Toggle between adding and removing the "active" class,
                to highlight the button that controls the panel */
                this.classList.toggle("active");

                /* Toggle between hiding and showing the active panel */
                var panel = this.querySelector(".accordion-content");
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } 
                else {
                    panel.style.display = "block";
                }
            });
        }
    });
</script>
