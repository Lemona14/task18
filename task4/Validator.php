<?php

class Validator
{
    private $errors = [];

    public function validate($data, $rules)
    {
        foreach ($rules as $field => $fieldRules) {
            $value = trim($data[$field] ?? '');

            foreach ($fieldRules as $rule => $ruleValue) {
                if ($rule === 'required' && empty($value)) {
                    $this->addError($field, "$field is required.");
                } elseif ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "Invalid email format.");
                } elseif ($rule === 'min' && strlen($value) < $ruleValue) {
                    $this->addError($field, "$field must be at least $ruleValue characters.");
                } elseif ($rule === 'numeric' && !is_numeric($value)) {
                    $this->addError($field, "$field must contain only numbers.");
                }
            }
        }
        return empty($this->errors);
    }

    private function addError($field, $message)
    {
        $this->errors[$field] = $message;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
