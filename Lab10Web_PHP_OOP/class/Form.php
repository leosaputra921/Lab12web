<?php
class Form {
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form") {
        $this->action = $action;
        $this->submit = $submit;
    }

    // Setiap field memiliki name, label, type, options, required, dan default.
    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "") {
        $allowed = ["text", "email", "date", "textarea", "select", "radio", "checkbox", "password"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "required" => $required, "default" => $default
        ];
    }

    private function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm($values = []) {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<div class="form-grid">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $values[$field["name"]] ?? $field["default"];
            $required = $field["required"] ? " required" : "";
            echo '<div class="form-field"><label>' . $this->e($field["label"]) . '</label>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $required . '>' . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$value === (string)$v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$value === (string)$v) ? " checked" : "";
                        echo '<label class="choice"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $required . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                case "checkbox":
                    $selectedValues = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, array_map('strval', $selectedValues), true) ? " checked" : "";
                        echo '<label class="choice"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    $type = in_array($field["type"], ["email", "date", "password"], true) ? $field["type"] : "text";
                    echo '<input type="' . $type . '" name="' . $name . '" value="' . ($type === "password" ? "" : $this->e($value)) . '"' . $required . '>';
            }
            echo '</div>';
        }
        echo '</div><button type="submit">' . $this->e($this->submit) . '</button></form>';
    }
}
