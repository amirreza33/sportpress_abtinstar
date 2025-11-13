<?php
function add_multiple_assigned_fields_to_taxonomy() {
    for ($i = 1; $i <= 4; $i++): ?>
        <div class="form-field term-assigned-wrap">
            <label for="assigend_index_<?= $i ?>">ترم مرتبط #<?= $i ?> (assigend_index)</label>
            <select name="assigend_index[<?= $i ?>]" id="assigend_index_<?= $i ?>">
                <option value="">انتخاب کنید</option>
                <?php
                // فقط ترم‌هایی که والد دارند را بارگذاری می‌کنیم
                $child_terms = get_terms([
                    'taxonomy' => 'mo_test_part',
                    'hide_empty' => false,

                ]);
                foreach ($child_terms as $child) {
                    echo '<option value="' . esc_attr($child->term_id) . '">' . esc_html($child->name) . '</option>';
                }
                ?>
            </select>
        </div>
    <?php endfor; ?>
    <?php
}
add_action('mo_test_part_add_form_fields', 'add_multiple_assigned_fields_to_taxonomy', 10, 2);


function edit_multiple_assigned_fields_in_taxonomy($term) {
    $assigned_indexes = get_term_meta($term->term_id, 'assigend_indexes', true) ?: [];
    ?>
    <?php for ($i = 1; $i <= 4; $i++): ?>
        <tr class="form-field term-assigned-wrap">
            <th scope="row"><label for="assigend_index_<?= $i ?>">ترم مرتبط #<?= $i ?></label></th>
            <td>
                <select name="assigend_index[<?= $i ?>]" id="assigend_index_<?= $i ?>">
                    <option value="">انتخاب کنید</option>
                    <?php
                    // فقط ترم‌هایی که والد دارند را بارگذاری می‌کنیم
                    $child_terms = get_terms([
                        'taxonomy' => 'mo_test_part',
                        'hide_empty' => false,

                    ]);
                    foreach ($child_terms as $child) {
                        $selected = (isset($assigned_indexes[$i]) && $assigned_indexes[$i] == $child->term_id) ? 'selected' : '';
                        echo '<option value="' . esc_attr($child->term_id) . '" ' . $selected . '>' . esc_html($child->name) . '</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
    <?php endfor; ?>
    <?php
}
add_action('mo_test_part_edit_form_fields', 'edit_multiple_assigned_fields_in_taxonomy', 10, 2);


function save_multiple_assigned_meta_fields($term_id) {
    if (isset($_POST['assigend_index']) && is_array($_POST['assigend_index'])) {
        $assigned_indexes = [];
        foreach ($_POST['assigend_index'] as $key => $value) {
            if (!empty($value)) {
                $assigned_indexes[$key] = intval($value);
            }
        }
        update_term_meta($term_id, 'assigend_indexes', $assigned_indexes);
    }
}
add_action('created_mo_test_part', 'save_multiple_assigned_meta_fields', 10, 2);
add_action('edited_mo_test_part', 'save_multiple_assigned_meta_fields', 10, 2);
