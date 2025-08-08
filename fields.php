<?php

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
     return;
}

acf_add_local_field_group([
     'key' => 'group_bento_box',
     'title' => 'Bento Box',
     'fields' => [
          [
               'key' => 'field_bento_items',
               'label' => 'Bento Items',
               'name' => 'bento_items',
               'type' => 'repeater',
               'instructions' => 'Add and reorder the stat cards as needed.',
               'required' => 0,
               'collapsed' => 'field_bento_number',
               'min' => 1,
               'layout' => 'row',
               'button_label' => 'Add Stat',
               'sub_fields' => [
                    [
                         'key' => 'field_bento_number',
                         'label' => 'Stat Number',
                         'name' => 'number',
                         'type' => 'text',
                         'instructions' => 'Big number or stat (e.g., 25%)',
                         'required' => 1,
                         'wrapper' => [ 'width' => '50' ],
                    ],
                    [
                        'key' => 'field_bento_subheadline',
                        'label' => 'Subheadline (optional)',
                        'name' => 'subheadline',
                        'type' => 'text',
                        'instructions' => 'Smaller, styled word under the stat number (e.g. “increase”)',
                        'required' => 0,
                        'wrapper' => [ 'width' => '50' ],
                    ],
                    [
                         'key' => 'field_bento_label',
                         'label' => 'Label / Description',
                         'name' => 'label',
                         'type' => 'textarea',
                         'instructions' => 'Brief supporting text below the number.',
                         'required' => 1,
                         'rows' => 2,
                         'wrapper' => [ 'width' => '50' ],
                    ],
                    [
                         'key' => 'field_bento_size',
                         'label' => 'Box Size',
                         'name' => 'size',
                         'type' => 'select',
                         'instructions' => 'Choose layout size for this stat.',
                         'required' => 0,
                         'choices' => [
                              '' => 'Default',
                              'wide' => 'Wide (2 columns)',
                              'tall' => 'Tall (2 rows)',
                              'big' => 'Big (2x2)',
                         ],
                         'default_value' => '',
                         'wrapper' => [ 'width' => '33' ],
                    ],
               ],
          ],
     ],
     'location' => [
          [
               [
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/bento-box',
               ],
          ],
     ],
     'menu_order' => 0,
     'position' => 'normal',
     'style' => 'default',
     'label_placement' => 'top',
     'instruction_placement' => 'label',
     'hide_on_screen' => '',
]);
