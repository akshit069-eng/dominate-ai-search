<?php
/**
 * Template Name: Menu Page
 *
 * @package WordPress
 * @since 1.0.0
 */

get_header(); ?>

<!--WRAP-1-->
<div class="wrap-1">
    <!--MENU-->
    <section class="j-menu jmn-2 sec text-center mid-gap">
        <!--<h2 data-aos="fade-up" data-aos-once="true" data-aos-delay="350" data-aos-duration="500">Explore Our Menu</h2>-->
        <div class="row flex-row tabs-nav jt-2">
            <div class="i-col tab-nav-link current" data-target="#juices">
                <div class="t-btn item wrp item-center" data-aos="zoom-in" data-aos-once="true" data-aos-delay="100">
                    <img
                        src="https://staging5.juicinglifebar.com/wp-content/uploads/2026/06/juices-img.png"
                        class="m-pic"
                        alt="juices"
                    />
                </div>
                <div class="cap" data-aos="fade-up" data-aos-once="true" data-aos-delay="200" data-aos-duration="500">
                    <a href="#/" class="cpt item-center">Juices</a>
                </div>
            </div>
            <div class="i-col tab-nav-link" data-target="#bowls">
                <div class="t-btn item wrp item-center" data-aos="zoom-in" data-aos-once="true" data-aos-delay="200">
                    <img
                        src="https://staging5.juicinglifebar.com/wp-content/uploads/2026/06/bowls-img.png"
                        class="m-pic"
                        alt="bowls"
                    />
                </div>
                <div class="cap" data-aos="fade-up" data-aos-once="true" data-aos-delay="300" data-aos-duration="500">
                    <a href="#/" class="cpt item-center">Smoothie Bowls</a>
                </div>
            </div>

            <div class="i-col tab-nav-link" data-target="#smoothies">
                <div class="t-btn item wrp item-center" data-aos="zoom-in" data-aos-once="true" data-aos-delay="300">
                    <img
                        src="https://staging5.juicinglifebar.com/wp-content/uploads/2026/06/smoothies-img.png"
                        class="m-pic"
                        alt="smoothies"
                    />
                </div>
                <div class="cap" data-aos="fade-up" data-aos-once="true" data-aos-delay="400" data-aos-duration="500">
                    <a href="#/" class="cpt item-center">Smoothies</a>
                </div>
            </div>
            <div class="i-col tab-nav-link" data-target="#flatbreads">
                <div class="t-btn item wrp item-center" data-aos="zoom-in" data-aos-once="true" data-aos-delay="400">
                    <img
                        src="https://staging5.juicinglifebar.com/wp-content/uploads/2026/06/flatbread-img.png"
                        class="m-pic"
                        alt="flatbreads"
                    />
                </div>
                <div class="cap" data-aos="fade-up" data-aos-once="true" data-aos-delay="500" data-aos-duration="500">
                    <a href="#/" class="cpt item-center">Flatbreads</a>
                </div>
            </div>
            <div class="i-col tab-nav-link" data-target="#salads">
                <div class="t-btn item wrp item-center" data-aos="zoom-in" data-aos-once="true" data-aos-delay="500">
                    <img
                        src="https://staging5.juicinglifebar.com/wp-content/uploads/2026/06/salads-img.png"
                        class="m-pic"
                        alt="Salads"
                    />
                </div>
                <div class="cap" data-aos="fade-up" data-aos-once="true" data-aos-delay="600" data-aos-duration="500">
                    <a href="#/" class="cpt item-center">Salads/Wraps</a>
                </div>
            </div>
        </div>

        <div class="content mid-gap">
            <div class="acd-list">


                <div id="juices" class="tab-content tc">
                    <h3><?php echo get_field('juices_title'); ?></h3>
                    <?php if( have_rows('juices_menu') ): ?>
                    <ul class="row flex-grid cnt-row mid-gap">
                      <?php while( have_rows('juices_menu') ): the_row();
				$juices = get_sub_field('item_picture'); ?>
                        <li>
                          <?php if( get_sub_field('show_item_picture') ) :?>
                            <div class="j-pro pro-img">
                                <img
                                    src="<?php echo $juices['url']; ?>"
                                    alt="<?php echo $juices['alt']; ?>"
                                />
                            </div>
                            <?php endif; ?>
                            <div class="ovr-1 i-row flex-row jt-1">
                                <div class="i-col-1 i-col">
                                    <span class="j-tag"><?php echo get_sub_field('item_name'); ?></span>
                                    <span class="ing hide">INGREDIENTS</span>
                                    <?php echo get_sub_field('item_description'); ?>
                                    <p>
										Weight: <span class="i-qty">16OZ</span>
									</p>
                               
                                </div>
                                <div class="i-col-2 i-col">
                                    <span class="i-prc"><?php echo get_sub_field('item_price'); ?></span>
                                </div>
                            </div>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                </div>

				
                <div id="bowls" class="tab-content tc">
                    <h3><?php echo get_field('smoothie_bowls_title'); ?></h3>
                   <?php if( have_rows('smoothie_bowls') ): ?>
                   
                    <ul class="row flex-grid cnt-row mid-gap">
<?php while( have_rows('smoothie_bowls') ): the_row();
				$meals = get_sub_field('item_picture'); ?>
                        <li>
                           <?php if( get_sub_field('show_item_picture') ) :?>
                            <div class="j-pro">
                                <img src="<?php echo $meals['url']; ?>" alt="<?php echo $meals['alt']; ?>">
                            </div><?php endif; ?>
                            <div class="ovr-1 i-row flex-row jt-1">
                                <div class="i-col-1 i-col">
                                    <span class="j-tag"><?php echo get_sub_field('item_name'); ?></span>
                                    <span class="ing hide">INGREDIENTS</span>
                                    <?php echo get_sub_field('item_description'); ?>
                                </div>
                                <div class="i-col-2 i-col">
                                    <span class="i-prc"><?php echo get_sub_field('item_price'); ?></span>
                                </div>
                            </div>
                        </li><?php endwhile; ?>
                    
                    </ul><?php endif; ?>
                </div>
   
                <div id="smoothies" class="tab-content tc">
                    <h3><?php echo get_field('smoothies_title'); ?></h3>
                    <?php if( have_rows('smoothies_menu') ): ?>
                  <ul class="row flex-grid cnt-row mid-gap">
                        <?php while( have_rows('smoothies_menu') ): the_row();
				$drinks = get_sub_field('item_picture'); ?>
                       <li><?php if( get_sub_field('show_item_picture') ) :?>
                            <div class="j-pro pro-img">
                                <img src="<?php echo $drinks['url']; ?>" alt="<?php echo $drinks['alt']; ?>">
                            </div><?php endif; ?>
                            <div class="ovr-1 i-row flex-row jt-1">
                                <div class="i-col-1 i-col">
                                    <span class="j-tag"><?php echo get_sub_field('item_name'); ?></span>
                                    <span class="ing hide">INGREDIENTS</span>
                                    <?php echo get_sub_field('item_description'); ?>
                                </div>
                                <div class="i-col-2 i-col">
                                    <span class="i-prc"><?php echo get_sub_field('item_price'); ?></span>
                                </div>
                            </div>
                        </li><?php endwhile; ?>

                    </ul><?php endif; ?>
                </div>

         
                <div id="flatbreads" class="tab-content tc">
                    <h3><?php echo get_field('flatbreads_title'); ?></h3>
                    <?php if( have_rows('flatbreads_menu') ): ?>
                  <ul class="row flex-grid cnt-row mid-gap">
                        <?php while( have_rows('flatbreads_menu') ): the_row();
				$bread = get_sub_field('item_picture'); ?>
                         <li>
                            <?php if( get_sub_field('show_item_picture') ) :?><div class="j-pro pro-img">
                                <img src="<?php echo $bread['url']; ?>" alt="<?php echo $bread['alt']; ?>">
                            </div><?php endif; ?>
                            <div class="ovr-1 i-row flex-row jt-1">
                                <div class="i-col-1 i-col">
                                    <span class="j-tag"><?php echo get_sub_field('item_name'); ?></span>
                                    <span class="ing hide">INGREDIENTS</span>
                                    <?php echo get_sub_field('item_description'); ?>
                                </div>
                                <div class="i-col-2 i-col">
                                    <span class="i-prc"><?php echo get_sub_field('item_price'); ?></span>
                                </div>
                            </div>

                      
                        </li><?php endwhile; ?>
                        
                    </ul><?php endif; ?>
                </div>


                <div id="salads" class="tab-content tc">
                    <h3><?php echo get_field('salads_title'); ?></h3>
                    <?php if( have_rows('add_saladswraps_menu') ): ?>
                   <ul class="row flex-grid cnt-row mid-gap">
                        <?php while( have_rows('add_saladswraps_menu') ): the_row();
				$salad = get_sub_field('item_picture'); ?>
                       <li><?php if( get_sub_field('show_item_picture') ) :?>
                            <div class="j-pro pro-img">
                                <img
                                    src="<?php echo $salad['url']; ?>"
                                    alt="<?php echo $salad['alt']; ?>"
                                />
                            </div><?php endif; ?>
                            <div class="ovr-1 i-row flex-row jt-1">
                                <div class="i-col-1 i-col">
                                    <span class="j-tag"><?php echo get_sub_field('item_name'); ?></span>
                                    <span class="ing hide">INGREDIENTS</span>
                                    <?php echo get_sub_field('item_description'); ?>
                                </div>
                                <div class="i-col-2 i-col">
                                    <span class="i-prc"><?php echo get_sub_field('item_price'); ?></span>
                                </div>
                            </div>
                        </li><?php endwhile; ?>

                    </ul><?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="container hide">
    <div class="mobi_btn">
        <?php $file = get_field('upload_menu'); if( $file ): ?>
        <a href="<?php echo $file['url']; ?>" class="btn mobi">Download Menu</a>
        <?php endif; ?>
    </div>
</div>

<!--OUR MENU
      <section class="m-list sec text-center max-pad hide">
		
 <div class="container">
        <div class="tabs-nav-wrap">
          <ul class="tabs-nav flex-row">
            <li class="tab-nav-link t-btn current" data-target="#salads">Salads & Wraps</li>
			<li class="tab-nav-link t-btn" data-target="#juices">Cold Pressed Juices</li>
            <li class="tab-nav-link t-btn" data-target="#flatbreads">Flatbreads</li>
            <li class="tab-nav-link t-btn" data-target="#sandwich">Sandwiches</li>
            <li class="tab-nav-link t-btn" data-target="#sweetsandwich">Wellness Shots</li>
            <li class="tab-nav-link t-btn" data-target="#cafesides">Cafe Sides</li>
			<li class="tab-nav-link t-btn" data-target="#smoothies">Smoothies</li>
		
			<li class="tab-nav-link t-btn" data-target="#smoothie-bowls">Smoothie Bowls</li>
		  </ul>
			
        </div>
        <div class="content mid-pad">
          <div class="acd-list">
          <div id="salads" class="tab-content tc">
            <button class="accordion">Salads & Wraps</button>
            <div class="panel">
            <h2><?php echo get_field('salads_title'); ?></h2>
				<?php if( have_rows('add_saladswraps_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('add_saladswraps_menu') ): the_row();
				$salad = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $salad['url']; ?>" class="absolute-1" alt="<?php echo $salad['alt']; ?>">
						
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
					 
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                 <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
				<?php if( get_field('show_addition') ): ?>
				 <?php echo get_field('salads_addition'); ?>
				<?php endif; ?>
          </div>
          </div>
			  
		<div id="juices" class="tab-content tc">
            <button class="accordion">Cold Pressed Juices</button>
            <div class="panel">
            <h2><?php echo get_field('juices_title'); ?></h2>
				<?php if( have_rows('juices_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('juices_menu') ): the_row();
				$juices = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $juices['url']; ?>" class="absolute-1" alt="<?php echo $juices['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
				
				<?php if( get_field('show_juices_addition') ): ?>
				 <?php echo get_field('juices_addiotion'); ?>
				<?php endif; ?>
          </div>
          </div>
			  
          <div id="flatbreads" class="tab-content tc">
            <button class="accordion">Flatbreads</button>
            <div class="panel">
            <h2><?php echo get_field('flatbreads_title'); ?></h2>
           	<?php if( have_rows('flatbreads_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('flatbreads_menu') ): the_row();
				$bread = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $bread['url']; ?>" class="absolute-1" alt="<?php echo $bread['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
         
          </div>
          </div>
		   <div id="sandwich" class="tab-content tc">
            <button class="accordion">Sandwiches</button>
            <div class="panel">
            <h2><?php echo get_field('sandwiches_title'); ?></h2>
           	<?php if( have_rows('sandwiches_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('sandwiches_menu') ): the_row();
				$sandwich = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $sandwich['url']; ?>" class="absolute-1" alt="<?php echo $sandwich['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
				<?php if( get_field('sandwiches_description_p') ): ?>
				 <?php echo get_field('sandwiches_description'); ?>
				<?php endif; ?>
         
          </div>
          </div>
			  
		<div id="sweetsandwich" class="tab-content tc">
            <button class="accordion">Wellness Shots</button>
            <div class="panel">
            <h2><?php echo get_field('sweet_sandwiches_title'); ?></h2>
           	<?php if( have_rows('sweet_sandwiches_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('sweet_sandwiches_menu') ): the_row();
				$sweet = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $sweet['url']; ?>" class="absolute-1" alt="<?php echo $sweet['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
         
          </div>
          </div>
			  
			  
		  <div id="cafesides" class="tab-content tc">
            <button class="accordion">CAFÉ SIDES</button>
            <div class="panel">
            <h2><?php echo get_field('cafe_title'); ?></h2>
           	<?php if( have_rows('cafe_sides_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('cafe_sides_menu') ): the_row();
				$sides = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $sides['url']; ?>" class="absolute-1" alt="<?php echo $sides['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
         
          </div>
          </div>
			  
			  
		  <div id="smoothies" class="tab-content tc">
            <button class="accordion">Smoothies</button>
            <div class="panel">
            <h2><?php echo get_field('smoothies_title'); ?></h2>
           	<?php if( have_rows('smoothies_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('smoothies_menu') ): the_row();
				$drinks = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $drinks['url']; ?>" class="absolute-1" alt="<?php echo $drinks['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
				
				<?php if( get_field('smoothies_addition') ): ?>
				 <?php echo get_field('smoothies_addition_description'); ?>
				<?php endif; ?>
         
          </div>
          </div>
			  
		 <div id="liquidmeals" class="tab-content tc">
            <button class="accordion">Liquid Meals</button>
            <div class="panel">
            <h2><?php echo get_field('liquid_meals_title'); ?></h2>
           	<?php if( have_rows('liquid_meals_menu') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('liquid_meals_menu') ): the_row();
				$meals = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $meals['url']; ?>" class="absolute-1" alt="<?php echo $meals['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
         
          </div>
          </div>
		<div id="smoothie-bowls" class="tab-content tc">
            <button class="accordion">Smoothie Bowls</button>
            <div class="panel">
				<h2><?php echo get_field('smoothie_bowls_title'); ?></h2>
           
           	<?php if( have_rows('smoothie_bowls') ): ?>
            <ul class="t-row flex-row mid-gap">
				<?php while( have_rows('smoothie_bowls') ): the_row();
				$meals = get_sub_field('item_picture'); ?>
              <li class="menu_item">
                <div class="pd flex-row">
					<?php if( get_sub_field('show_item_picture') ) :?>
                  <div class="col-1 col">
                    <div class="img-block">
						
                    <img src="<?php echo $meals['url']; ?>" class="absolute-1" alt="<?php echo $meals['alt']; ?>">
						
                  </div>
                  </div>
					<?php endif; ?>
                  <div class="col-2 col">
                    <h3><?php echo get_sub_field('item_name'); ?></h3>
                    <?php echo get_sub_field('item_description'); ?>
                  </div>
                  <div class="col-3 col">
                    <p class="prc"><?php echo get_sub_field('item_price'); ?></p>
                  </div>
                </div>
              </li>
				<?php endwhile; ?>              
            </ul>
				<?php endif; ?>
				
				<?php if( get_field('smoothies_b_add') ): ?>
				 <?php echo get_field('smoothies_b_addition'); ?>
				<?php endif; ?>
         
          </div>
          </div>
        </div>
        </div>
        </div>
      </section>-->

<?php get_footer(); ?>
