import axios from 'axios'

const API_URL =
  'http://192.168.4.216/MPDI_NEW'

const API_KEY =
  'mpdi-secret-key'

/*
|--------------------------------------------------------------------------
| GET USERS
|--------------------------------------------------------------------------
*/

export async function getUsers() {

  const response =
    await axios.get(

      `${API_URL}/user.php`,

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
| ADD USER
|--------------------------------------------------------------------------
*/

export async function addUser(
  payload: any
) {

  const response =
    await axios.post(

      `${API_URL}/user.php`,

      payload,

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
| UPDATE USER
|--------------------------------------------------------------------------
*/

export async function updateUser(
  payload: any
) {

  const response =
    await axios.put(

      `${API_URL}/user.php`,

      payload,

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
| DELETE USER
|--------------------------------------------------------------------------
*/

export async function deleteUserApi(
  ids: number[]
) {

  const response =
    await axios.delete(

      `${API_URL}/user.php`,

      {
        headers: {
          'x-api-key': API_KEY,
        },

        data: {
          ids,
        },
      }
    )

  return response.data
}
