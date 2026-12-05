import type { UserStatus } from './auth';

export type Coin = {
    id: number;
    name: string;
    code: string;
    symbol: string;
    status: UserStatus;
    created_at: string;
    updated_at: string;
};
