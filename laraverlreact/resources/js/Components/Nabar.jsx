import React from 'react'
import { Link } from '@inertiajs/react';

function Nabar() {
  return (
    <>
    <Link href="/">Home</Link> |
    <Link href="/about">About</Link> | 
    <Link href="/contact">Contact</Link>|
    <hr />
    </>
  )
}

export default Nabar