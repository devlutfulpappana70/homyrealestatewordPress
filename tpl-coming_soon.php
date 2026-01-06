<?php
/* Template Name: No Footer Page */
/**
 * @package HOMY
 * @author  Template Path
 * @version 1.0
 */
?>
<?php 

get_header('') ;

while (have_posts()): the_post();
     the_content(); 
endwhile; 

get_footer('coming-soon') ; 

?>
