import axios from 'axios'

const API_URL =
  'http://192.168.4.216/MPDI_NEW'

const API_KEY =
  'mpdi-secret-key'

/*
|--------------------------------------------------------------------------
| GET SETTING
|--------------------------------------------------------------------------
*/

export async function getSetting() {

  const response =
    await axios.get(

      `${API_URL}/setting.php`,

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
| UPDATE SETTING
|--------------------------------------------------------------------------
*/

export async function updateSetting(
  payload: any
) {

  const response =
    await axios.post(

      `${API_URL}/setting.php`,

      payload,

      {
        headers: {
          'x-api-key': API_KEY,
        },
      }
    )

  return response.data
}
