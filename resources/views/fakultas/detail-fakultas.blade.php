<x-layout>
    <h1>Detail Fakultas</h1>
    <table  class ="table">
       <tbody>
           <tr>
              <td>Nama fakultas</td>
              <td>:</td>
              <td>{{$fakultas->nama_fakultas}}</td>
        </tr>  
        <tr>      
            <td>Nama Dekan </td>
            <td> :</td>
            <td>{{$fakultas->nama_dekan}}</td>

           </tr>
        </body>
   </table>
</x-layout>