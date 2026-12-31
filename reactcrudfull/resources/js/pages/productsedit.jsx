import { ArrowLeft, PackagePlus, Save } from "lucide-react";
import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Head, Link, useForm } from "@inertiajs/react";
import {update} from '@/actions/App/Http/Controllers/ProductController'

export default function Productedit({product}) {
    const [description, setDescription] = useState("");
    const { data, setData, post, processing, errors, patch } = useForm({
        name: product.name,
        quantity: product.quantity,
        price: product.price,
        description: product.description,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
// console.log('hello')
        patch(update(product));

        // post("/products", {
        //     onSuccess: () => {
        //         console.log("Product added successfully!");
        //     },
        // });
    };
    return (
        <>
            <Head title="Add product" />

            <div className="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
                <div className="flex items-center gap-3">
                    <Link href="/products">
                        <Button
                            type="button"
                            variant="outline"
                            size="icon"
                            aria-label="Back to products"
                        >
                            <ArrowLeft />
                        </Button>
                    </Link>
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">
                            Add product
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Add a new product to your inventory.
                        </p>
                    </div>
                </div>

                <div className="overflow-hidden rounded-xl border bg-card shadow-sm">
                    <div className="flex items-center gap-3 border-b px-5 py-4 md:px-7">
                        <div className="flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                            <PackagePlus className="size-5" />
                        </div>
                        <div>
                            <h2 className="font-semibold">
                                Product information
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Enter the details customers will see.
                            </p>
                        </div>
                    </div>

                    <form onSubmit={handleSubmit} className="p-5 md:p-7">
                        <div className="grid gap-6 md:grid-cols-2">
                            <div className="grid gap-2 md:col-span-2">
                                <Label htmlFor="name">Product name</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    value={data.name}
                                    onChange={(e) =>
                                        setData("name", e.target.value)
                                    }
                                    placeholder="e.g. Premium leather wallet"
                                    required
                                />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="quantity">Quantity</Label>
                                <Input
                                    id="quantity"
                                    type="number"
                                    min="0"
                                    value={data.quantity}
                                    onChange={(e) =>
                                        setData("quantity", e.target.value)
                                    }
                                    required
                                />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="price">Price</Label>
                                <div className="relative">
                                    <span className="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground">
                                        $
                                    </span>
                                    <Input
                                        id="price"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value={data.price}
                                        onChange={(e) =>
                                            setData("price", e.target.value)
                                        }
                                        required
                                    />
                                </div>
                            </div>

                            <div className="grid gap-2 md:col-span-2">
                                <div className="flex items-center justify-between">
                                    <Label htmlFor="description">
                                        Description
                                    </Label>
                                    <span className="text-xs text-muted-foreground">
                                        {description.length}/500
                                    </span>
                                </div>
                                <textarea
                                    id="description"
                                    value={data.description}
                                    onChange={(e) =>
                                        setData("description", e.target.value)
                                    }
                                    rows={5}
                                    maxLength={500}
                                    required
                                    className="w-full resize-none rounded-md border border-input bg-transparent px-3 py-2 text-sm"
                                    placeholder="Describe the product..."
                                />
                            </div>
                        </div>
                        <div className="mt-7 flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:justify-end">
                            <Link href="/products" className="sm:w-auto">
                                <Button
                                    type="button"
                                    variant="outline"
                                    className="w-full sm:w-auto"
                                >
                                    Cancel
                                </Button>
                            </Link>
                            <Button type="submit" disabled={processing}>
                                <Save />
                                {processing ? "Saving..." : "Save product"}
                            </Button>
                        </div>
                    </form>
                </div>
            </div>
        </>
    );
}
