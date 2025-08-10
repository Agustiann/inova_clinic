<?php

class UserIdentity extends CUserIdentity
{
    private $_id;
    private $_inputRole;

    public function __construct($username, $password, $role)
    {
        parent::__construct($username, $password);
        $this->_inputRole = $role;
    }

    public function authenticate()
    {
        $user = Pengguna::model()->findByAttributes(array('username' => $this->username));

        if ($user === null) {
            $this->errorCode = self::ERROR_USERNAME_INVALID;
        } elseif (!password_verify($this->password, $user->password)) {
            $this->errorCode = self::ERROR_PASSWORD_INVALID;
        } elseif ($user->role !== $this->_inputRole) {
            $this->errorCode = self::ERROR_UNKNOWN_IDENTITY;
        } else {
            $this->_id = $user->id;
            $this->setState('nama_lengkap', $user->nama_lengkap);
            $this->setState('role', $user->role);
            $this->errorCode = self::ERROR_NONE;
        }
        return !$this->errorCode;
    }

    public function getId()
    {
        return $this->_id;
    }
}
