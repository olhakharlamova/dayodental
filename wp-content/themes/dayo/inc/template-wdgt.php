<?php
    /*function add_jquery() {
    wp_enqueue_script( 'jquery-library', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js' );
    }
    add_action( 'admin_enqueue_scripts', 'add_jquery' );*/


	add_action('admin_init', 'post_custom_box', 1);
    add_action('admin_init', 'page_custom_box', 1);
	add_action('save_post', 'postdoctor_save_postdata');
    function post_custom_box() {
        add_meta_box('custom_doctor', 'Select Doctors', 'doctor_custom_box', 'post', 'normal', 'core');
    }
    function page_custom_box() {
        add_meta_box('custom_doctor', 'Select Doctors', 'doctor_custom_box', 'page', 'normal', 'core');
    }   
    function doctor_custom_box() {
        global $post,$wpdb;
        $args = array(
            'meta_key'    => 'role',
            'meta_value'  => '5',
            'orderby'     => 'email',
            'order'       => 'ASC' 

         );
        $alldoctor = get_users( $args );
            //print_r($alldoctor);
        ?>
        
        <form>
            <?php /*
            <div class="form-group">
                <label for="">Doctor Selection</label>
                <select id="example_enableFiltering_includeSelectAllOption" multiple="multiple" name="select[]">
                    <?php foreach ($alldoctor as $doctor) { ?>
                        <option value="<?php echo $doctor->user_email; ?>" name="doctor_list"><?php echo $doctor->display_name; ?></option>
                    <?php } ?>
                </select>
            </div>
            <?php */
            $postmeta = get_post_meta($post->ID, 'doctor_list');
             ?>
            <table class="acf-table">
                <thead>
                    <tr>
                        <th class="acf-row-handle">&nbsp;</th>
                        <th class="acf-th acf-th-text" style="width: 100%;">Doctor Name</th>
                        <!--<th class="acf-th acf-th-text" style="width: 50%;">Area of Expertise (1 expertise per line) </th>-->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alldoctor as $key => $doctor) { 

                    /*echo '<pre>';
                    print_r($doctor->user_email);
                    echo '</pre>';*/


                     ?>
                    <tr>
                        <td class="acf-row-handle">
                            <input <?php if($doctor->user_email==$postmeta[0][$key]['selected']){ echo 'checked="checked"'; } ?> type="checkbox" name="doctor[<?php echo $key;?>][selected]" value="<?php echo $doctor->user_email; ?>" class="doctor"/>
                        </td>
                        <td class="acf-th acf-th-text" style="width: 100%;">
                            <?php echo $doctor->display_name.'  ('.$doctor->user_email.')'; ?>
                        </td>
                        <?php 
                        /*
                        <td class="acf-th acf-th-text" style="width: 50%;">
                            <textarea name="doctor[<?php echo $key;?>][expertise]" class="expertise"><?php echo ($postmeta[0][$key]['expertise'] != '')?$postmeta[0][$key]['expertise']:''; ?></textarea>
                        </td>
                        <?php */?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </form>
        
        <!--<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
        <script>
          $(document).ready(function() { 

            //diable textboxes of all unchecked doctors on page load 
            $('.doctor').each(function(){
                if(!$(this).is(':checked')){
                    $(this).parents('tr').find('td textarea.expertise').prop('disabled',true);
                }
            });
               
            //diable textboxes of doctor on checkbox click
            $('.doctor').click(function(e){
                if($(e.currentTarget).is(':checked')){
                    $(e.currentTarget).parents('tr').find('td textarea.expertise').prop('disabled',false);
                }
                else{
                    $(e.currentTarget).parents('tr').find('td textarea.expertise').val('').prop('disabled',true);
                }
            });
          });
        </script>-->

    <?php }


    function postdoctor_save_postdata($post_id) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
            return $post_id;

        if ('post' == $_POST['post_type']) {
            if (!current_user_can('edit_post', $post_id))
                return $post_id;
        }
        
        //echo '<pre>'; print_r($_POST['doctor']); echo '</pre>'; exit();
        //update_post_meta($post_id, 'doctor_list', $_POST['select']);
        update_post_meta($post_id, 'doctor_list', $_POST['doctor']);
        return;
        
    }
?>