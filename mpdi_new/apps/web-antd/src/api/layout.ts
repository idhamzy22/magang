import axios from 'axios'

const API_URL =
  'http://192.168.4.216/MPDI_NEW'

const API_KEY =
  'mpdi-secret-key'

/*
|--------------------------------------------------------------------------
| GET LAYOUTS
|--------------------------------------------------------------------------
*/

export async function getLayouts() {

  const response =
    await axios.get(

      `${API_URL}/layout_list.php`,

      {
        headers: {
          'x-api-key': API_KEY,
        },
      }
    )

  return response.data
}

/*
|--------------------------------------------------------------------------
| GET CHANNEL
|--------------------------------------------------------------------------
*/

export async function getLayoutChannels(
  id: number
) {

  const response =
    await axios.get(

      `${API_URL}/layout_channel.php?id=${id}`,

      {
        headers: {
          'x-api-key': API_KEY,
        },
      }
    )

  return response.data
}
