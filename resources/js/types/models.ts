export type Company = {
    id: number
    name: string
    email: string | null
    phone: string | null
    website: string | null
    address: string | null
    notes: string | null
    user_id: number
    created_at: string
    updated_at: string
}

export type Contact = {
    id: number
    first_name: string
    last_name: string
    email: string | null
    phone: string | null
    job_title: string | null
    notes: string | null
    company_id: number | null
    user_id: number
    created_at: string
    updated_at: string
}

export type Project = {
    id: number
    name: string
    status: string
    description: string | null
    price: number | null
    start_date: string | null
    end_date: string | null
    notes: string | null
    company_id: number | null
    user_id: number
    created_at: string
    updated_at: string
}

export type Paginated<T> = {
    data: T[]
    current_page: number
    last_page: number
    per_page: number
    total: number
    from: number | null
    to: number | null
    links: { url: string | null; label: string; active: boolean }[]
}
