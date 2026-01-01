<?php
/*
Plugin Name: Kupietools CLI Opener
Description: Opens the Expert Mode CLI navigation
Version: 1.0
Author: Michael Kupietz
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}


/* add section for this plugin to KupieTools admin area menu, if desired, otherwise remove this section ~/

add_action('admin_menu', function () {
    global $menu;
    $exists = false;
    
    if ($menu) {
        foreach($menu as $item) {
            if (isset($item[0]) && $item[0] === 'KupieTools') {
                $exists = true;
                break;
            }
        }
    }
    
    if (!$exists) {
        add_menu_page(
            'KupieTools Settings',
            'KupieTools',
            'manage_options',
            'kupietools',
            function() {
                echo '<div class="wrap"><h1>KupieTools</h1>';
                do_action('kupietools_sections');
                echo '</div>';
            },
            'dashicons-admin-tools'
        );
    }
});


// Register settings
    add_action('admin_init', function() {
        register_setting('ktwp_cli_opener_options', 'ktwp_cli_opener_checkbox_1');
        register_setting('ktwp_cli_opener_options', 'ktwp_cli_opener_checkbox_2');
        register_setting('ktwp_cli_opener_options', 'ktwp_cli_opener_text_area_1');
        register_setting('ktwp_cli_opener_options', 'ktwp_cli_opener_text_area_2');
    });
    

// Add THIS plugin's section
    add_action('kupietools_sections', function() {
        ?>
        <details class="card ktwpcache" style="max-width: 800px; padding: 20px; margin-top: 20px;" open="true">
            <summary style="font-weight:bold;"><!-- SETTINGS SECTION TITLE --></summary>
            <!-- SETTINGS SECTION DESCRIPTION OR INSTRUCTIONS GO HERE -->
            <form method="post" action="options.php">
                <?php
                settings_fields('ktwp_cli_opener_options');
                ?>
                <div>
                    <p>
                        <label>
                            <input type="checkbox" name="ktwp_cli_opener_checkbox_1" value="1" 
                                <?php checked(get_option('ktwp_cli_opener_checkbox_1', '1'), '1'); // default checked 
?>> 
                            <strong>Checkbox_1 label</strong>
                        </label>
                    </p>
                    <p>
                        <label>
                            <input type="checkbox" name="ktwp_cli_opener_checkbox_2" value="1"
                                <?php checked(get_option('ktwp_cli_opener_checkbox_2', '0'), '1'); // default unchecked  
?>>
                            <strong>Checkbox_2 label</strong>
                        </label>
                    </p>
                    <p>
                        <label>
							<strong>Text area 1:</strong><br>
							<textarea rows="4" name="ktwp_cli_opener_text_area_1" style="width: 100%; margin-top: 10px;"><?php echo esc_attr(get_option('ktwp_cli_opener_text_area_1', "TEXT_AREA_1_DEFAULT_VALUE")); ?></textarea> 
                           
                        </label>
                    </p>
                   <p>
                        <label>
							<strong>Text area 2:</strong><br>
							<textarea rows="4" name="ktwp_cli_opener_text_area_2" style="width: 100%; margin-top: 10px;"><?php echo esc_attr(get_option('ktwp_cli_opener_text_area_2', "TEXT_AREA_2_DEFAULT_VALUE")); ?></textarea> 
                           
                        </label>
                    </p>
                  
                </div>
                <?php submit_button('Save Settings'); ?>
            </form>
        </details>
        <?php
    });
//}); 

$checkbox_1 = get_option('ktwp_cli_opener_checkbox_1','1'); // default checked, if never set before 
$checkbox_2 = get_option('ktwp_cli_opener_checkbox_2','0'); // default unchecked, if never set before 
// Each will return '1' if checked, '0' if unchecked
$text_area_1 = get_option('ktwp_cli_opener_text_area_1',"TEXT_AREA_1_DEFAULT_VALUE");
$text_area_2 = get_option('ktwp_cli_opener_text_area_2',"TEXT_AREA_2_DEFAULT_VALUE"); 
 
 /~ End Kupietools menu entry */


/* Create UI Tab if desired. Otherwise remove this section */

// Add the control panel HTML and required scripts/styles
function ktwp_cli_opener_enqueue_assets() {
    wp_enqueue_style('ktwp_cli_opener-styles', plugins_url('css/style.css', __FILE__));
    wp_enqueue_script('ktwp_cli_opener-script', plugins_url('js/script.js', __FILE__), array('jquery'), '1.0',  array('in_footer' => true,'strategy'  => 'defer'));
}
add_action('wp_enqueue_scripts', 'ktwp_cli_opener_enqueue_assets');



/* if you want to display the panel in a wordpress page with a shortcode, this will let you. Remove this if not needed. 
add_shortcode("SHORTCODE-HERE","ktwp_cli_opener_plugin_content");
end shortcode */


//function to generate the plugin visual content
function ktwp_cli_opener_plugin_content($args = [], $content = null /* you can remove these parameters if you're not using a shortcode */) {
/* you can remove this shortcode parameter block if you're not using a shortcode */
$args = shortcode_atts(
        [
            "shortcode-parameter-1" => "parameter-1-default-value",
            "shortcode-parameter-2" => "parameter-2-default-value"
			
        ],
        $args,
        "ktwp_cli_opener_plugin_content"
    );
 /* end of shortcode parameter block */   
?>

            <div class="ktwp_cli_opener-panel-content">
              <p>Are you sure you want to switch to viewing this website in the "expert mode" command-line interface?</p><p> This will switch to a terminal emulator, load this page, and allow you to browse this website and view its contents by typing text commands. </p><p>
				Plus there might be, y'know, some fun stuff hidden in there. Just for geeks.
				</p>
				<p><a href="/cli.html" style="color:blue;"><u>Let's go!</u></a></p>
      
			<!-- <button id="ktwp_cli_opener-reset-button" style="width: 100%; padding: 8px; background: #808080; color: white; border: none; border-radius: 3px; cursor: pointer; margin-top: 10px;">RESET BUTTON TEXT, IF YOU WANT ONE</button> -->
        </div>
       <?php
}


// Add the popup control panel HTML to the footer
function ktwp_cli_opener_add_control_panel_popup() {
/*note: ktwp-kupietabs-tab-div class will identify all tabs created this way so other instances of this framework—or any other plugin, like KupieTools Draggable Elements for instance—can find them. */
    ?>
    <div id="ktwp_cli_opener-control" class="ktwp_cli_opener-control">
       <button class="ktwp_cli_opener-icon">
    <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.88 103.53" style="enable-background:new 0 0 122.88 103.53" xml:space="preserve"><style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style><g><path class="st0" d="M5.47,0h111.93c3.01,0,5.47,2.46,5.47,5.47v92.58c0,3.01-2.46,5.47-5.47,5.47H5.47 c-3.01,0-5.47-2.46-5.47-5.47V5.47C0,2.46,2.46,0,5.47,0L5.47,0z M31.84,38.55l17.79,18.42l2.14,2.13l-2.12,2.16L31.68,80.31 l-5.07-5l15.85-16.15L26.81,43.6L31.84,38.55L31.84,38.55z M94.1,79.41H54.69v-6.84H94.1V79.41L94.1,79.41z M38.19,9.83 c3.19,0,5.78,2.59,5.78,5.78s-2.59,5.78-5.78,5.78c-3.19,0-5.78-2.59-5.78-5.78S35,9.83,38.19,9.83L38.19,9.83z M18.95,9.83 c3.19,0,5.78,2.59,5.78,5.78s-2.59,5.78-5.78,5.78c-3.19,0-5.78-2.59-5.78-5.78S15.75,9.83,18.95,9.83L18.95,9.83z M7.49,5.41 h107.91c1.15,0,2.09,0.94,2.09,2.09v18.32H5.4V7.5C5.4,6.35,6.34,5.41,7.49,5.41L7.49,5.41z"/></g></svg>
		
    <span class="ktwp_cli_opener-hover-text">Open "Expert Mode" CLI Navigation</span>
</button>
		
    </div> <div ID="ktwp_cli_opener-panel" class="ktwp_cli_opener-panel ktwp-kupietabs-panel-div">
            <div class="ktwp_cli_opener-panel-header">
               CLI Website Navigation
                <button class="ktwp_cli_opener-close-button">&times;</button>
            </div>
<?php ktwp_cli_opener_plugin_content() ?>
		</div>
<script id="ktwp_cli_opener_inline_script">
/* stop event listeners from bubbling */	['mousedown','mouseover','dragstart','touchstart','touchmove','click'].forEach(thisAction => {
document.getElementById("ktwp_cli_opener-panel").addEventListener(thisAction, function(event) { event.stopPropagation();});});

/* I originally created a parent container so I could have a flexbox to append the divs to as children so multiple plugins' tabs stacked automatically; but I decided that's not needed, I'll just count the kupietab elements and multiply to calculate the right top, so it's set explicitly. 
*/

/* move the new tab to stack under tabs from other KupieTools plugins, if desired (which it probably is.) Remove this section if you don't want that. */ 

const ktwp_cli_opener_numOfKupieTabs=document.getElementsByClassName("ktwp-kupietabs-tab-div").length; /* start at 0 so no offset from 182px */
const ktwp_cli_opener_thisTab=document.getElementById("ktwp_cli_opener-control");
	ktwp_cli_opener_thisTab.classList.add("ktwp-kupietabs-tab-div"); /* have to do it this way because sometimes page optimizers defer scripts... this might not run at all until after all tabs have been added to the page */
	ktwp_cli_opener_thisTab.style.top = (130 + ktwp_cli_opener_numOfKupieTabs * 38) + "px";
ktwp_cli_opener_thisTab.style.display = "block";
/* end move the new tab to stack under tabs from other KupieTools plugins */

	const ktwp_cli_opener_thisPanel=document.getElementById("ktwp_cli_opener-panel");
ktwp_cli_opener_thisPanel.style.top = (140 + ktwp_cli_opener_numOfKupieTabs * 38) + "px";
	ktwp_cli_opener_thisPanel.style.left=20+"px";
</script>
    <?php
}
add_action('wp_footer', 'ktwp_cli_opener_add_control_panel_popup');

/* End create UI Tab */

