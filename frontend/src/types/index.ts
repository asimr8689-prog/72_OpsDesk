export type Role = 'admin' | 'it_staff' | 'employee'

export interface Department {
  id: number
  name: string
  description: string | null
}

export interface User {
  id: number
  name: string
  email: string
  role: Role
  department_id: number | null
  department?: Department | null
  job_title: string | null
  is_active: boolean
}

export interface TicketCategory {
  id: number
  name: string
  description: string | null
  color: string
  is_active: boolean
}

export type TicketStatus = 'open' | 'in_progress' | 'on_hold' | 'resolved' | 'closed'
export type TicketPriority = 'low' | 'medium' | 'high' | 'urgent'

export interface TicketComment {
  id: number
  ticket_id: number
  user_id: number
  body: string
  is_internal: boolean
  user?: User
  created_at: string
}

export interface Ticket {
  id: number
  ticket_number: string
  subject: string
  description: string
  status: TicketStatus
  priority: TicketPriority
  category_id: number | null
  category?: TicketCategory | null
  department_id: number | null
  department?: Department | null
  created_by: number
  creator?: User
  assigned_to: number | null
  assignee?: User | null
  comments?: TicketComment[]
  due_at: string | null
  resolved_at: string | null
  created_at: string
}

export type AssetType = 'hardware' | 'software'
export type AssetStatus = 'available' | 'assigned' | 'maintenance' | 'retired'

export interface AssetAssignment {
  id: number
  asset_id: number
  user_id: number
  user?: User
  assigned_at: string
  returned_at: string | null
  notes: string | null
}

export interface Asset {
  id: number
  asset_tag: string
  name: string
  type: AssetType
  category: string | null
  manufacturer: string | null
  model: string | null
  serial_number: string | null
  purchase_date: string | null
  purchase_cost: number | null
  warranty_expires_at: string | null
  status: AssetStatus
  department_id: number | null
  department?: Department | null
  current_assignment?: AssetAssignment | null
  notes: string | null
}

export interface Paginated<T> {
  data: T[]
  current_page: number
  last_page: number
  total: number
  per_page: number
}
