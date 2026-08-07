import axios from 'axios'

const API_URL =
  'http://192.168.4.216/MPDI_NEW'

const API_KEY =
  'mpdi-secret-key'

/*
|--------------------------------------------------------------------------
| GET DEVICE LIST
|--------------------------------------------------------------------------
*/

export async function getDevices() {

  const response = await axios.get(
    `${API_URL}/device_list.php`,
    {
      headers: {
        'x-api-key': API_KEY,
      },
    }
  )

  return response.data
}
