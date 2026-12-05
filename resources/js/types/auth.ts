export type Role = {
    id: number;
    name: string;
};

export type UserStatus = 'active' | 'inactive';

export type User = {
    id: number;
    username: string;
    email: string;
    avatar?: string;
    status: UserStatus;
    must_change_password: boolean;
    can_be_deleted?: boolean;
    can_toggle_status?: boolean;
    role?: Role | null;
    two_factor_enabled?: boolean;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User | null;
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
