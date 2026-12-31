import { destroy, edit } from '@/actions/App/Http/Controllers/ProductController';
import { Link } from '@inertiajs/react';
import {  SquarePen , Trash } from 'lucide-react';

export default function Product({ products = [] }) {
    return (
        <div className="w-full overflow-x-auto p-4">
            <table className="w-full border-collapse border border-border text-sm">
                <thead className="bg-muted">
                    <tr>
                        <th className="border border-border px-4 py-3 text-left font-medium">Name</th>
                        <th className="border border-border px-4 py-3 text-left font-medium">Description</th>
                        <th className="border border-border px-4 py-3 text-left font-medium">Quantity</th>
                        <th className="border border-border px-4 py-3 text-left font-medium">Price</th>
                        <th className="border border-border px-4 py-3 text-left font-medium">Acation</th>
                        
                    </tr>
                </thead>
                <tbody>
                    {products.map((product) => (
                        <tr key={product.id}>
                            <td className="border border-border px-4 py-3">{product.name}</td>
                            <td className="border border-border px-4 py-3">{product.description}</td>
                            <td className="border border-border px-4 py-3">{product.quantity}</td>
                            <td className="border border-border px-4 py-3">{product.price}</td>
                            <td className="border border-border px-4 py-3 flex gap-4">
                               <Link href={edit(product)}><SquarePen/></Link>
                                <Link href={destroy(product)}><Trash></Trash></Link>
                            </td>

                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}