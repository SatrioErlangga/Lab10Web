<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "value"    => $value,
            "required" => $required
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form-oop">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? " required" : "";
            $val  = $field["value"];

            echo '<tr><td class="label-col"><label>' . $this->e($field["label"]) . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $req . '>' . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label class="inline"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checkedVals = is_array($val) ? $val : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array($v, $checkedVals) ? " checked" : "";
                        echo '<label class="inline"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "email":
                    echo '<input type="email" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td></td><td><button type="submit" class="btn-primary">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
