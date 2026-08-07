import axios from 'axios'

const API_URL =
  'http://192.168.4.216/MPDI_NEW'

const API_KEY =
  'mpdi-secret-key'

export async function getGroups() {

  const response = await axios.get(
    `${API_URL}/group_list.php`,
    {
      headers: {
        'x-api-key': API_KEY,
      },
    }
  )

  return response.data
}

export async function updateGroup(
  data: any
) {

  const response = await axios.post(
    `${API_URL}/update_group.php`,
    data,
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
| GET GROUP CHANNELS
|--------------------------------------------------------------------------
*/

export async function getGroupChannels(
  id: number
) {

  const response = await axios.get(
    `${API_URL}/group_channel.php?id=${id}`,
    {
      headers: {
        'x-api-key': API_KEY,
      },
    }
  )

  return response.data
}
