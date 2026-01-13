export interface SidebarItem {
    name: string;
    route: string;
    icon: any;
    params?: Record<string, string | number>;
    children?: string[];
    show: boolean;
}

export interface ICompany {
    id: number;
    name: string;
    default_currency: Currency;
    billing_currency: string;
    exchange_rate: number;
    website?: string;
    phone?: string;
    address?: string;
    email?: string;
    tax_id?: string;
}
export interface IUser {
    id: string;
    name: string;
    username: string;
    type: string;
    status: string;
    created_at: Date;
    roles?: string[];
    verified_at?: Date;
    permissions: string[];
    company?: ICompany;
}

interface IEntityRole {
    id: string;
    name: string;
}

export interface IEntity {
    id: string;
    type: string;
    name: string;
    identification_type: string;
    identification_number: string;
    email?: string;
    phone?: string;
    address?: string;
    roles: IEntityRole[];
}

interface IPayment {
    id: number;
    code: string;
    date: string;
    serie?: string;
    original_currency: Currency;
    original_amount: number;
    currency: Currency;
    amount: number;
    method: string;
    balance: number;
    reference: string;
    bank_account?: IBankAccount;
    type?: string;
    status?: string;
    is_valid?: boolean;
    created_at: Date;
    user?: IUser;
    canceller?: IUser;
    cancellation_reason?: string;
    canceled_at?: Date;
    loan?: {
        client?: {
            name: string;
        };
    };
}

type Currency = 'USD' | 'NIO';

interface IInvoiceItem {
    external_id?: string;
    description: string;
    quantity: number;
    original_currency: Currency;
    original_unit_price: number;
    original_total_price: number;
    unit_price: number;
    total_price: number;
}

interface IInvoice {
    id?: number;
    type: 'VENTA' | 'COMPRA';
    currency: Currency;
    exchange_rate: number;
    subtotal: number;
    discount: number;
    base: number;
    total: number;
    notes: string;
    items: IInvoiceItem[];
    user?: IUser;
    code?: string;
    date?: string;
    serie?: string;
    date?: string;
    status?: string;
    payments?: IPayment[];
    entity?: IEntity;
    is_valid?: boolean;
    canceller?: IUser;
    cancellation_reason?: string;
    canceled_at?: Date;
}

export interface ISerie {
    id: number;
    name: string;
    prefix: string;
}

export interface IBankAccount {
    id: number;
    number: string;
    bank_name: string;
    holder: string;
    currency: Currency;
    status: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    from: number | null;
    next_page_url: string | null;
    prev_page_url: string | null;
    links: PaginationLink[];
}
