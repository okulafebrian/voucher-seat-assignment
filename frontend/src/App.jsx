import { useState } from "react";
import Swal from "sweetalert2";

function App() {
  const [name, setName] = useState('');
  const [id, setId] = useState('');
  const [flightNumber, setFlightNumber] = useState('');
  const [date, setDate] = useState('');
  const [aircraft, setAircraft] = useState('');

  const API_URL = import.meta.env.VITE_API_URL;

  async function handleSubmit(e) {
    try {
      e.preventDefault()
      await checkVoucher();
      await generateVoucher();
    } catch (error) {
      Swal.fire({
        icon: 'error',
        title: 'Failed',
        text: error.message
      })
    }
  }
  
  async function checkVoucher() {
    const response = await fetch(`${API_URL}/check`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        flightNumber,
        date
      })
    });

    const responseBody = await response.json();
    console.log(responseBody);

    if (response.status != 200) {
      throw new Error(responseBody.message)
    }

    if (responseBody.exists == true) {
      throw new Error('Vouchers have already been generated for this flight and date')
    }
  }

  async function generateVoucher() {
    const response = await fetch(`${API_URL}/generate`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        name,
        id,
        flightNumber,
        date,
        aircraft
      })
    });

    const responseBody = await response.json();
    console.log(responseBody);

    if (response.status != 200) {
      throw new Error(responseBody.message)
    }

    if (responseBody.success == true) {
      Swal.fire({
        icon: 'success',
        title: 'Seat Numbers',
        text: responseBody.seats.join(" - ")
      }).then((result) => {
        if (result.isConfirmed) {
          setName('');
          setId('');
          setFlightNumber('');
          setDate('');
          setAircraft('');
        }
      });
    }
  }

  return (
    <>
      <form onSubmit={handleSubmit}>
        <div className="w-5/6 p-8 mx-auto font-mono">
          <div className="mb-6">
            <h1 className="text-3xl font-bold">
              VOUCHER SEAT ASSIGNMENT
            </h1>
          </div>
          <div className="space-y-4">
            <div>
              <label className="text-gray-900">Crew Name</label>
              <div className="mt-2">
                <input type="text" value={name} onChange={(e) => setName(e.target.value)} className="block w-1/2 rounded-md bg-white px-3 py-2 outline-1 -outline-offset-1 outline-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
              </div>
            </div>
            <div>
              <label className="text-gray-900">Crew ID</label>
              <div className="mt-2">
                <input type="text" value={id} onChange={(e) => setId(e.target.value)} className="block w-1/2 rounded-md bg-white px-3 py-2 outline-1 -outline-offset-1 outline-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
              </div>
            </div>
            <div>
              <label className="text-gray-900">Flight Number</label>
              <div className="mt-2">
                <input type="text" value={flightNumber} onChange={(e) => setFlightNumber(e.target.value)} className="block w-1/2 rounded-md bg-white px-3 py-2 outline-1 -outline-offset-1 outline-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
              </div>
            </div>
            <div>
              <label className="text-gray-900">Flight Date</label>
              <div className="mt-2">
                <input type="date" value={date} onChange={(e) => setDate(e.target.value)} className="block w-1/2 rounded-md bg-white px-3 py-2 outline-1 -outline-offset-1 outline-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600" />
              </div>
            </div>
            <div>
              <label className="text-gray-900">Aircraft Type</label>
              <div className="mt-2 grid grid-cols-1">
                <select value={aircraft} onChange={(e) => setAircraft(e.target.value)} className="col-start-1 row-start-1 appearance-none w-1/2 rounded-md w-1/2 bg-white py-2 pr-8 pl-3 outline-1 -outline-offset-1 outline-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                  <option value=""></option>
                  <option value="ATR">ATR</option>
                  <option value="Airbus 320">Airbus 320</option>
                  <option value="Boeing 737 Max">Boeing 737 Max</option>
                </select>
                <div className="w-1/2 col-start-1 row-start-1 self-center pointer-events-none">
                  <svg viewBox="0 0 16 16" fill="currentColor" data-slot="icon" aria-hidden="true" className="mr-2 size-4 justify-self-end text-gray-500">
                    <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div className="mt-6">
            <button type="submit" className="rounded-md bg-indigo-600 px-3 py-2 font-semibold text-white hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
              Generate Vouchers
            </button>
          </div>
        </div>
      </form>
    </>
  )
}

export default App
