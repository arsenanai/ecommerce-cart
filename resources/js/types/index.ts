export interface User {
  id: number;
  name: string;
  email: string;
  role: 'user' | 'admin';
  balance: number;
}

export interface Product {
  id: number;
  name: string;
  description: string | null;
  price: number;
  stockQuantity: number;
  isActive: boolean;
  createdAt: string;
}

export interface CartItem {
  id: number;
  product: Product;
  quantity: number;
  subtotal: number;
}

export interface Cart {
  id: number;
  items: CartItem[];
  total: number;
}

export interface OrderItem {
  id: number;
  productId: number;
  productName: string;
  quantity: number;
  unitPrice: number;
  subtotal: number;
}

export interface Order {
  id: number;
  status: 'pending' | 'completed' | 'cancelled';
  totalAmount: number;
  items?: OrderItem[];
  createdAt: string;
}

export interface Setting {
  key: string;
  value: string;
}
