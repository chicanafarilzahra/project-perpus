import React from "react";
import bukuA from "../assets/images/onepiece.jpg";
import laskar from "../assets/images/Laskar_Pelangi_film.jpg";

const Catalog = () => {
  const books = [
    { id: 1, title: "Buku A", year: 2020, image: onepiece },
    { id: 2, title: "Buku B", year: 2021, image: laskar }
  ];

  return (
    <div className="grid grid-cols-3 gap-4">
      {books.map((book) => (
        <div key={book.id} className="border p-4 rounded flex flex-col shadow-sm hover:shadow-md transition-shadow">
          {/* Gambar Buku */}
        <img src="/images/onepiece.jpg" alt="Buku A" className="..." />
        <img src="/images/Laskar_Pelangi_film.jpg" alt="Buku B" className="..." />


          {/* Judul Buku */}
          <h2 className="font-bold text-lg mb-2">{book.title}</h2>

          {/* Tahun Terbit */}
          <div className="flex items-center gap-1 mb-4 text-gray-600">
            <span role="img" aria-label="year">📅</span>
            <p>{book.year}</p>
          </div>

          {/* Tombol Edit & Hapus */}
          <div className="flex gap-2 mt-auto">
            <button className="bg-yellow-400 text-black px-3 py-1 rounded text-sm flex items-center gap-1 hover:bg-yellow-500">
              <span role="img" aria-label="edit">✏️</span>
              Edit
            </button>
            <button className="bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1 hover:bg-red-700">
              <span role="img" aria-label="delete">🗑️</span>
              Hapus
            </button>
          </div>
        </div>
      ))}
    </div>
  );
};

export default Catalog;
