    <section class="sign-up">
        <div class="container">
            <div class="columns">
                <div class="column column-left">
                    <h3 class="section-name"><?php echo get_field('signup_subtitle', 'option'); ?></h3>
                    <h2 class="section-title"><?php echo get_field('signup_title', 'option'); ?></h2>
                    <p class="section-description"><?php echo get_field('signup_description', 'option'); ?></p>
                    <div class="form-wrap">
                        <?php $form_shortcode = get_field('form_shortcode', 'option'); ?>
                        <?php echo do_shortcode( $form_shortcode ); ?>
                    </div>
                    <div class="content"><?php echo get_field('signup_content', 'option'); ?></div>
                </div>
                <div class="column column-right">
                    <?php
                        $image = get_field('signup_image', 'option');
                        if( $image ):
                    ?>
                        <div class="image-wrap">
                            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                    <?php
                        endif;
                    ?>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="container">
            <div class="top-row">
                <div class="columns">
                    <div class="column column-left">
                        <?php
                            $logo = get_field('logo_footer', 'option');
                            if( $logo ):
                        ?>
                                <div class="logo-wrap">
                                    <a href="<?php echo HOME_URL; ?>">
                                        <img src="<?php echo $logo['url']; ?>" alt="<?php echo bloginfo(); ?>">
                                    </a>
                                </div>
                        <?php
                            endif;
                        ?>
                        <div class="description">
                            <p><?php echo get_field('description_footer', 'option'); ?></p>
                        </div>
                        <div class="social-links">
                            <?php
                                $social_links = get_field('social_links', 'option');
                                if( $social_links ):
                                    if( $social_links['facebook'] != ''): 
                            ?>
                                        <div class="social facebook-link">
                                            <a href="<?php echo $social_links['facebook']; ?>" target=_blank>
                                                <div class="icon-wrap">
                                                    <svg width="15" height="22" viewBox="0 0 15 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M13 1H10C8.6739 1 7.4021 1.52678 6.4645 2.46447C5.52678 3.40215 5 4.67392 5 6V9H2V13H5V21H9V13H12L13 9H9V6C9 5.73478 9.1054 5.48043 9.2929 5.29289C9.4804 5.10536 9.7348 5 10 5H13V1Z" stroke="white" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                                Facebook
                                            </a>
                                        </div>
                                <?php 
                                    endif; 
                                    if( $social_links['linkedin'] != ''): 
                                ?>
                                        <div class="social linkedin-link">
                                            <a href="<?php echo $social_links['linkedin']; ?>" target=_blank>
                                                <div class="icon-wrap">
                                                    <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_186_2005)">
                                                        <path d="M4.32842 19.25H0.319345V6.39805H4.32842V19.25ZM2.32173 4.64492C1.04003 4.64492 0 3.58789 0 2.31172C0 1.69861 0.24461 1.11062 0.680018 0.677087C1.11543 0.243555 1.70597 0 2.32173 0C2.93749 0 3.52803 0.243555 3.96343 0.677087C4.39884 1.11062 4.64345 1.69861 4.64345 2.31172C4.64345 3.58789 3.60342 4.64492 2.32173 4.64492ZM19.329 19.25H15.3286V12.9937C15.3286 11.5027 15.2984 9.59062 13.2442 9.59062C11.1598 9.59062 10.8405 11.2105 10.8405 12.8863V19.25H6.83571V6.39805H10.6808V8.15117H10.7369C11.272 7.14141 12.5796 6.07578 14.5302 6.07578C18.5868 6.07578 19.3333 8.73555 19.3333 12.1902V19.25H19.329Z" fill="white"/>
                                                        </g>
                                                        <defs>
                                                        <clipPath id="clip0_186_2005">
                                                        <rect width="19.3333" height="22" fill="white"/>
                                                        </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                LinkedIn
                                            </a>
                                        </div>
                                <?php 
                                    endif; 
                                    if( $social_links['instagram'] != ''): 
                                ?>
                                        <div class="social instagram-link">
                                            <a href="<?php echo $social_links['instagram']; ?>" target=_blank>
                                                <div class="icon-wrap">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_186_1886)">
                                                        <path d="M11.9991 16.4446C14.4537 16.4446 16.4436 14.4547 16.4436 12.0001C16.4436 9.54551 14.4537 7.55566 11.9991 7.55566C9.54453 7.55566 7.55469 9.54551 7.55469 12.0001C7.55469 14.4547 9.54453 16.4446 11.9991 16.4446Z" stroke="white" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M2 16.4444V7.55556C2 4.48731 4.48731 2 7.55556 2H16.4444C19.5127 2 22 4.48731 22 7.55556V16.4444C22 19.5127 19.5127 22 16.4444 22H7.55556C4.48731 22 2 19.5127 2 16.4444Z" stroke="white" stroke-width="2.5"/>
                                                        <path d="M18.1113 5.90071L18.123 5.8877" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </g>
                                                        <defs>
                                                        <clipPath id="clip0_186_1886">
                                                        <rect width="24" height="24" fill="white"/>
                                                        </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                Instagram
                                            </a>
                                        </div>
                            <?php 
                                    endif; 
                                endif;
                            ?>
                        </div>
                    </div>
                    <div class="column column-right">
                        <div class="navigation-columns">
                            <div class="navigation-column">
                                <?php
                                    $left_navigation = get_field('left_navigation', 'option');
                                    if( $left_navigation ):
                                ?>
                                    <div class="title"><?php echo $left_navigation['title']; ?></div>
                                    <ul class="navigation">
                                        <?php
                                            if( $left_navigation['navigation'] ):
                                                foreach ($left_navigation['navigation'] as $key => $page):
                                                    if( isset($page['link']['url']) && isset($page['link']['title']) ):
                                                    
                                        ?>
                                                        <li><a href="<?php echo $page['link']['url']; ?>"><?php echo $page['link']['title']; ?></a></li>
                                        <?php
                                                    endif;
                                                endforeach;
                                            endif
                                        ?>
                                    </ul>
                                <?php
                                    endif;
                                ?>
                            </div>
                            <div class="navigation-column">
                                <?php
                                    $right_navigation = get_field('right_navigation', 'option');
                                    if( $right_navigation ):
                                ?>
                                    <div class="title"><?php echo $right_navigation['title']; ?></div>
                                    <ul class="navigation">
                                        <?php
                                            if( $right_navigation['navigation'] ):
                                                foreach ($right_navigation['navigation'] as $key => $page):
                                                    if( isset($page['link']['url']) && isset($page['link']['title']) ):
                                                    
                                        ?>
                                                        <li><a href="<?php echo $page['link']['url']; ?>"><?php echo $page['link']['title']; ?></a></li>
                                        <?php
                                                    endif;
                                                endforeach;
                                            endif
                                        ?>
                                    </ul>
                                <?php
                                    endif;
                                ?>
                            </div>
                            <div class="navigation-column">
                                <div class="title">Contact Details</div>
                                <ul class="navigation">
                                    <li><a href="mailto:<?php echo get_field('email', 'option'); ?>"><?php echo get_field('email', 'option'); ?></a></li>
                                    <?php
                                        $offices = get_field('offices', 'option');
                                        if( $offices ):
                                            foreach( $offices as $key => $office ):
                                                if( isset( $office ) ):
                                    ?>
                                                    <li>
                                                        <span><?php echo $office['name']; ?></span>
                                                        <p><?php echo $office['address']; ?></p>
                                                        <a class="underline-link" href="tel:<?php echo $office['phone']; ?>"><?php echo $office['phone']; ?></a>
                                                    </li>
                                    <?php
                                                endif;
                                            endforeach;
                                        endif;
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bottom-row">
                <div class="bottom-navigation">
                     <ul>
                    <?php 
                        $bottom_navigation = get_field('bottom_navigation', 'option');
                        if( $bottom_navigation ):
                            foreach( $bottom_navigation as $key => $page ):
                                if( isset($page['link']['url']) && isset($page['link']['title']) ):
                            
                    ?>     
                           <li><a href="<?php echo $page['link']['url']; ?>"><?php echo $page['link']['title']; ?></a></li>      
                    <?php
                                endif;
                            endforeach;
                        endif;
                    ?>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
<?php wp_footer(); ?>
</body>
</html>
