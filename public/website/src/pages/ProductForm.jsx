import { useState } from 'react'

export default function ProductForm() {
  const [images, setImages] = useState([])

  const handleImageUpload = (e) => {
    const files = Array.from(e.target.files)
    setImages([...images, ...files.map((file) => URL.createObjectURL(file))])
  }

  return (
    <form className="space-y-4 p-6 bg-white shadow rounded-xl">
      <input type="text" placeholder="Product Name" className="w-full border p-2 rounded" />
      <textarea placeholder="Description" className="w-full border p-2 rounded"></textarea>
      <input type="number" placeholder="Price" className="w-full border p-2 rounded" />
      <input type="number" placeholder="Stock" className="w-full border p-2 rounded" />
      <select className="w-full border p-2 rounded">
        <option>Electronics</option>
        <option>Clothing</option>
        <option>Books</option>
      </select>

      <div>
        <label className="font-semibold">Upload Images</label>
        <input type="file" multiple onChange={handleImageUpload} />
        <div className="flex gap-3 mt-2">
          {images.map((img, idx) => (
            <img key={idx} src={img} alt="preview" className="w-20 h-20 rounded object-cover" />
          ))}
        </div>
      </div>

      <button type="submit" className="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:opacity-90">
        Save Product
      </button>
    </form>
  )
}