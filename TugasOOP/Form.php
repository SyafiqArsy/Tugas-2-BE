<?php
class Form {
    private $action;
    private $method;
    private $form_elements = [];

    public function __construct($action, $method = "post") {
        $this->action = $action;
        $this->method = $method;
    }

    public function addText($name, $label) {
        $this->form_elements[] = "<label>$label</label><br><input type='text' name='$name'><br><br>";
    }

    public function addPassword($name, $label) {
        $this->form_elements[] = "<label>$label</label><br><input type='password' name='$name'><br><br>";
    }

    public function addRadio($name, $label, $options = []) {
        $html = "<label>$label</label><br>";
        foreach ($options as $value => $text) {
            $html .= "<input type='radio' name='$name' value='$value'> $text<br>";
        }
        $this->form_elements[] = $html . "<br>";
    }

    public function addCheckbox($name, $label, $options = []) {
        $html = "<label>$label</label><br>";
        foreach ($options as $value => $text) {
            $html .= "<input type='checkbox' name='$name' value='$value'> $text<br>";
        }
        $this->form_elements[] = $html . "<br>";
    }

    public function addDropdown($name, $label, $options = []) {
        $html = "<label>$label</label><br><select name='$name'>";
        foreach ($options as $value => $text) {
            $html .= "<option value='$value'>$text</option>";
        }
        $html .= "</select><br><br>";
        $this->form_elements[] = $html;
    }

    public function addTextarea($name, $label) {
        $this->form_elements[] = "<label>$label</label><br><textarea name='$name'></textarea><br><br>";
    }

    public function addSubmit($value) {
        $this->form_elements[] = "<input type='submit' value='$value'>";
    }

    public function display() {
        echo "<form action='{$this->action}' method='{$this->method}'>";
        foreach ($this->form_elements as $element) {
            echo $element;
        }
        echo "</form>";
    }
}
?>
