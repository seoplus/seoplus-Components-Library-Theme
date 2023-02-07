# ACF Icon Selector Field

An font icon selector field that lets you preview a font icon.

### Compatibility

This ACF field type is compatible with:
* ACF 5+

### Setup

1. Replace the content of `css/acf-icons-field.css` with the css provided from your icon font.
2. Replace the current font icon in the `fonts/` folder, with the icon font you want to use.
3. Add the css classes provided by the font to the `font-info.json` file replace with your list.
4. JSON structute: "bi" - font default class. ["bi-alarm-fill", "bi-alarm", "bi-align-bottom", ...] - icons classes we have. 
Example 1: `<i class="bi bi-info-circle"></i>`. We will have JSON settings { "bi" : [ "bi-info-circle" ] }
Example 2: `<i class="fa fa-left"></i>`. We will have JSON settings { "fa" : [ "fa-left" ] }
Example 3: `<i class="fa fa-left"></i>` and `<i class="fa fa-right"></i>`. We will have JSON settings { "fa" : [ "fa-left", "fa-right" ] }
5. In the file acf-icons-field.php uncomment line `add_action( 'admin_head', 'acf_load_select_icons_choices_print_styles' );` to register your styles.
6. In the ACF settings add `select` field with name `sp_select_icon`. Or Import JSON fiel with settings to the ACF from the file `acf/acf-export.json`.