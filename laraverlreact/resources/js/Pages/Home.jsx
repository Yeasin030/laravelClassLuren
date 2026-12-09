import React from 'react'

function Home(props) {
  return (
    <>
    {console.log({props})}
    <h1>{props.title}</h1>
    
    <table className="border" cellPadding="10" cellSpacing="0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        {props.students.map(student => (
          <tr key={student.id}>
            <td>{student.id}</td>
            <td>{student.name}</td>
            <td>{student.email}</td>
          </tr>
        ))}
      </tbody>
    </table>
    
    </>
  )
}

export default Home