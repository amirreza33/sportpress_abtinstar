<?php


namespace AsService;

class mo_Role
{

    protected string $role_name;
    protected string $label;
    protected array $capabilities;

    /**
     * @param string $role_name
     * @param string $label
     * @param array $capabilities
     *
     * @return UserRole
     */
    public function setup(string $role_name, string $label, array $capabilities = [])
    {
        $this->role_name = $role_name;
        $this->label = $label;
        $this->capabilities = $capabilities;

        return $this;
    }

    /**
     * Function to register the user role
     */
    public function register_user_role(): void
    {
        // Registering the user role with capabilities
        add_role($this->role_name, $this->label, $this->capabilities);
    }

    public function register(): void
    {
        add_action('init', [$this, 'register_user_role'], 0);
    }
}