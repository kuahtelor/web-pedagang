<?php

class Validator {
    protected $data = [];
    protected $errors = [];
    protected $rules = [];
    protected $field;
    protected $db;

    public function __construct($data = [], $db = null) {
        $this->data = $data;
        $this->db = $db;
    }

    /**
     * Set field yang akan divalidasi (Builder Pattern)
     */
    public function field($fieldName) {
        $this->field = $fieldName;
        $this->rules[$fieldName] = [];
        return $this;
    }

    /**
     * Rule: Field wajib diisi
     */
    public function required($message = null) {
        $value = $this->data[$this->field] ?? '';
        if (empty(trim($value))) {
            $message = $message ?? ucfirst($this->field) . " wajib diisi.";
            $this->errors[$this->field][] = $message;
        }
        return $this;
    }

    /**
     * Rule: Validasi numeric (int atau float)
     */
    public function numeric($message = null) {
        $value = $this->data[$this->field] ?? '';
        if ($value !== '' && !is_numeric($value)) {
            $message = $message ?? ucfirst($this->field) . " harus berupa angka.";
            $this->errors[$this->field][] = $message;
        }
        return $this;
    }

    /**
     * Rule: Panjang minimum
     */
    public function minLength($min, $message = null) {
        $value = $this->data[$this->field] ?? '';
        if (strlen($value) < $min) {
            $message = $message ?? ucfirst($this->field) . " minimal {$min} karakter.";
            $this->errors[$this->field][] = $message;
        }
        return $this;
    }

    /**
     * Rule: Panjang maksimum
     */
    public function maxLength($max, $message = null) {
        $value = $this->data[$this->field] ?? '';
        if (strlen($value) > $max) {
            $message = $message ?? ucfirst($this->field) . " maksimal {$max} karakter.";
            $this->errors[$this->field][] = $message;
        }
        return $this;
    }

    /**
     * Rule: Nilai harus ada dalam array (whitelist)
     */
    public function in($array, $message = null) {
        $value = $this->data[$this->field] ?? '';
        if ($value !== '' && !in_array($value, $array)) {
            $allowed = implode(', ', $array);
            $message = $message ?? ucfirst($this->field) . " harus salah satu dari: {$allowed}.";
            $this->errors[$this->field][] = $message;
        }
        return $this;
    }

    /**
     * Rule: Unique check di database
     */
    public function unique($table, $column, $exceptId = null, $message = null) {
        if (!$this->db) {
            throw new Exception("Database connection required for unique validation.");
        }

        $value = $this->data[$this->field] ?? '';
        
        if ($value === '') {
            return $this;
        }

        if ($exceptId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS cnt FROM {$table} WHERE {$column} = ? AND id != ?");
            $stmt->execute([$value, $exceptId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) AS cnt FROM {$table} WHERE {$column} = ?");
            $stmt->execute([$value]);
        }

        $result = $stmt->fetch();
        $count = $result ? (int)$result['cnt'] : 0;

        if ($count > 0) {
            $message = $message ?? ucfirst($this->field) . " sudah terdaftar.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Konfirmasi field (misal: password = password_confirmation)
     */
    public function confirmed($confirmationField = null, $message = null) {
        $confirmationField = $confirmationField ?? $this->field . '_confirmation';
        
        $value = $this->data[$this->field] ?? '';
        $confirmValue = $this->data[$confirmationField] ?? '';

        if ($value !== $confirmValue) {
            $message = $message ?? ucfirst($this->field) . " dan konfirmasi tidak cocok.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Validasi format tanggal
     */
    public function dateFormat($format = 'Y-m-d', $message = null) {
        $value = $this->data[$this->field] ?? '';
        
        if ($value === '') {
            return $this;
        }

        $date = DateTime::createFromFormat($format, $value);
        $valid = $date && $date->format($format) === $value;

        if (!$valid) {
            $message = $message ?? ucfirst($this->field) . " harus berformat {$format}.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Validasi email
     */
    public function email($message = null) {
        $value = $this->data[$this->field] ?? '';
        
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $message = $message ?? ucfirst($this->field) . " format email tidak valid.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Nilai minimum (untuk angka)
     */
    public function min($min, $message = null) {
        $value = $this->data[$this->field] ?? '';
        
        if ($value !== '' && is_numeric($value) && (float)$value < $min) {
            $message = $message ?? ucfirst($this->field) . " minimal {$min}.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Nilai maksimum (untuk angka)
     */
    public function max($max, $message = null) {
        $value = $this->data[$this->field] ?? '';
        
        if ($value !== '' && is_numeric($value) && (float)$value > $max) {
            $message = $message ?? ucfirst($this->field) . " maksimal {$max}.";
            $this->errors[$this->field][] = $message;
        }

        return $this;
    }

    /**
     * Rule: Regex pattern validation
     */
    public function pattern($pattern, $message = null) {
        $value = $this->data[$this->field] ?? '';
        
        if ($value !== '' && !preg_match($pattern, $value)) {
            $message = $message ?? ucfirst($this->field) . " format tidak valid.";
            $this->errors[$this->field][] = $message;
        }
        
        return $this;
    }

    /**
     * Tambah error custom secara manual
     */
    public function addError($fieldName, $message) {
        if (!isset($this->errors[$fieldName])) {
            $this->errors[$fieldName] = [];
        }
        $this->errors[$fieldName][] = $message;
        return $this;
    }

    /**
     * Cek apakah ada error
     */
    public function fails() {
        return !empty($this->errors);
    }

    /**
     * Cek apakah validasi berhasil
     */
    public function passes() {
        return empty($this->errors);
    }

    /**
     * Get semua error
     */
    public function errors() {
        $flatErrors = [];
        foreach ($this->errors as $field => $messages) {
            foreach ($messages as $message) {
                $flatErrors[] = $message;
            }
        }
        return $flatErrors;
    }

    /**
     * Get error untuk field tertentu
     */
    public function error($fieldName) {
        return $this->errors[$fieldName] ?? [];
    }

    /**
     * Static method untuk create instance
     */
    public static function make($data, $db = null) {
        return new static($data, $db);
    }
}