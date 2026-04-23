<?php

namespace App\DTOs;

use Illuminate\Http\Request;

// Schema: users(id, name, email, password, bio, avatar)
// role, username, niche → schema-ல் இல்லை, remove செய்கிறோம்
final readonly class UserData
{
    public function __construct(
        public string  $name,
        public string  $email,
        public ?string $bio,
        public ?string $avatarPath,
        public ?string $password,
    ) {}

    public static function fromRequest(Request $request, ?string $avatarPath = null): self
    {
        return new self(
            name:       $request->string('name')->toString(),
            email:      $request->string('email')->toString(),
            bio:        $request->input('bio'),
            avatarPath: $avatarPath,
            password:   $request->input('password'),
        );
    }

    public function toArray(): array
    {
        $data = [
            'name'   => $this->name,
            'email'  => $this->email,
            'bio'    => $this->bio,
            'avatar' => $this->avatarPath,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        return array_filter($data, fn($v) => $v !== null);
    }
}
