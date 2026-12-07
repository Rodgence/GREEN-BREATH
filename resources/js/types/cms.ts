export type Localized = string | Record<string, string>;

export interface Section {
    id: number;
    type: string;
    name: string | null;
    content: Record<string, unknown>;
    settings: SectionSettings;
    data: Record<string, any>;
}

export interface SectionSettings {
    background?: 'none' | 'light' | 'muted' | 'dark' | 'primary' | 'accent';
    padding?: 'sm' | 'md' | 'lg';
    alignment?: 'left' | 'center';
    container?: 'normal' | 'wide' | 'full';
}

export interface CmsPage {
    id: number;
    slug: string;
    title: string;
    subtitle?: string | null;
    excerpt?: string | null;
    body?: string | null;
    is_home: boolean;
    meta_title?: string | null;
    meta_description?: string | null;
    og_image?: string | null;
    status?: string;
    updated_at?: string;
    sections: Section[];
}

export interface SiteSettings {
    name: string;
    tagline?: string | null;
    registration?: string | null;
    logo?: string | null;
    favicon?: string | null;
    primary_color?: string | null;
    accent_color?: string | null;
    email?: string | null;
    phone?: string | null;
    address?: string | null;
    map_embed?: string | null;
    office_hours?: string | null;
    social: Record<string, string | null>;
    footer_about?: string | null;
    copyright?: string | null;
    default_seo_title?: string | null;
    default_seo_description?: string | null;
    newsletter_enabled?: boolean;
    maintenance_mode?: boolean;
}

export interface MenuLink {
    label: Localized | string;
    href: string;
    target?: string;
    children?: MenuLink[];
}

export interface SharedProps {
    name: string;
    locale: string;
    locales: Record<string, string>;
    auth: {
        user: {
            id: number;
            name: string;
            email: string;
            job_title?: string | null;
            avatar?: string | null;
            initials: string;
            roles: string[];
            permissions: string[];
            mfa_enabled?: boolean;
        } | null;
    };
    settings: SiteSettings;
    menus: {
        main: MenuLink[];
        footer: MenuLink[];
        legal: MenuLink[];
    };
    flash: {
        success?: string | null;
        error?: string | null;
        status?: string | null;
    };
    adminNav?: AdminNavItem[];
    [key: string]: unknown;
}

export interface AdminNavItem {
    label: string;
    route: string;
    icon: string;
    permission: string | null;
    url: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
    links: { url: string | null; label: string; active: boolean }[];
}

export interface Meta {
    title?: string;
    description?: string | null;
    image?: string | null;
    type?: string;
    published_at?: string;
}
