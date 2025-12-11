<?php
/**
 * Header Block Template.
 */

$className = 'acf-wizard-header';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
?>

<header class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-header-container">
        <div class="acf-wizard-header-content">
            <!-- Logo -->
            <div class="acf-wizard-header-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="acf-wizard-logo-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
                </a>
            </div>

			<!-- Navigation -->
			<nav class="acf-wizard-header-nav">
			    <ul class="acf-wizard-nav-menu">
		        	<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
	        		<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">Projects</a></li>
	    		    <li><a href="#about">About</a></li>
        			<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
    			</ul>
			</nav>

            <!-- CTA Buttons -->
            <div class="acf-wizard-header-actions">
                <a href="#resume" class="acf-wizard-header-link">Resume</a>
                <a href="#contact" class="acf-wizard-header-cta">Contact Me</a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="acf-wizard-mobile-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>