<?php
/**
 * Footer Block Template.
 */

$className = 'acf-wizard-footer';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}
?>

<footer class="<?php echo esc_attr($className); ?>">
    <div class="acf-wizard-footer-main">
        <div class="acf-wizard-footer-container">
            <div class="acf-wizard-footer-grid">
                <!-- Company Info -->
                <div class="acf-wizard-footer-column">
                    <h3 class="acf-wizard-footer-logo"><?php echo esc_html(get_bloginfo('name')); ?></h3>
                    <p class="acf-wizard-footer-tagline">Sales Engineer sharing insights on AI, cloud computing,
                        WordPress, and the evolving tech landscape.</p>
                    <div class="acf-wizard-footer-social">
                        <a href="#" class="acf-wizard-footer-social-link" aria-label="Twitter">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z">
                                </path>
                            </svg>
                        </a>
                        <a href="#" class="acf-wizard-footer-social-link" aria-label="Facebook">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
                            </svg>
                        </a>
                        <a href="#" class="acf-wizard-footer-social-link" aria-label="LinkedIn">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z">
                                </path>
                                <circle cx="4" cy="4" r="2"></circle>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Content Links -->
                <div class="acf-wizard-footer-column">
                    <h4 class="acf-wizard-footer-heading">Content</h4>
                    <ul class="acf-wizard-footer-links">
                        <li><a href="<?php echo esc_url(home_url('/blog')); ?>">Blog</a></li>
                        <li><a href="<?php echo esc_url(home_url('/category/sales-engineering')); ?>">Sales
                                Engineering</a></li>
                        <li><a href="<?php echo esc_url(home_url('/category/ai-tech')); ?>">AI & Tech</a></li>
                        <li><a href="<?php echo esc_url(home_url('/category/cloud-computing')); ?>">Cloud Computing</a>
                        </li>
                        <li><a href="<?php echo esc_url(home_url('/category/wordpress')); ?>">WordPress</a></li>
                    </ul>
                </div>

                <!-- About Links -->
                <div class="acf-wizard-footer-column">
                    <h4 class="acf-wizard-footer-heading">About</h4>
                    <ul class="acf-wizard-footer-links">
                        <li><a href="#about">About Me</a></li>
                        <li><a href="#resume">Resume</a></li>
                        <li><a href="#experience">Experience</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <!-- Connect Links -->
                <div class="acf-wizard-footer-column">
                    <h4 class="acf-wizard-footer-heading">Connect</h4>
                    <ul class="acf-wizard-footer-links">
                        <li><a href="https://linkedin.com/in/madisonsadler" target="_blank" rel="noopener">LinkedIn</a>
                        </li>
                        <li><a href="https://github.com/msadler87" target="_blank" rel="noopener">GitHub</a></li>
                        <li><a href="https://twitter.com/msadler87" target="_blank" rel="noopener">Twitter/X</a></li>
                        <li><a href="mailto:contact@msadler87.local">Email</a></li>
                        <li><a href="#contact">Contact Form</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="acf-wizard-footer-bottom">
        <div class="acf-wizard-footer-container">
            <div class="acf-wizard-footer-bottom-content">
                <p class="acf-wizard-footer-copyright">
                    © <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name')); ?>. All rights reserved.
                </p>
                <div class="acf-wizard-footer-legal">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>