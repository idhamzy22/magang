const MPDI_API =
  import.meta.env.VITE_MPDI_API

const API_KEY =
  import.meta.env.VITE_API_KEY

/*
|--------------------------------------------------------------------------
| DEFAULT HEADER
|--------------------------------------------------------------------------
*/

const defaultHeaders = {
  'x-api-key': API_KEY,
}

/*
|--------------------------------------------------------------------------
| SENSOR INTERFACE
|--------------------------------------------------------------------------
*/

export interface SensorItem {

  layout_channel_id: number
  layout_id: number

  host: string
  port: number

  channel_number: number
  channel_index: number

  name: string
  value: string

  top: number
  left: number

  width: number
  height: number

  status: string
  color: string
}

/*
|--------------------------------------------------------------------------
| GET SENSOR DATA
|--------------------------------------------------------------------------
*/

export async function getSensorData(
  channel: number = 1,
): Promise<SensorItem[]> {

  try {

    /*
    |--------------------------------------------------------------------------
    | FETCH MPDI API
    |--------------------------------------------------------------------------
    */

    const res = await fetch(
      `${MPDI_API}/status_overview.php?id=${channel}`,
      {
        method: 'GET',

        headers: defaultHeaders,
      },
    )

    /*
    |--------------------------------------------------------------------------
    | CHECK RESPONSE STATUS
    |--------------------------------------------------------------------------
    */

    if (!res.ok) {

      console.error(
        'API Error Status:',
        res.status,
      )

      return []
    }

    /*
    |--------------------------------------------------------------------------
    | PARSE JSON
    |--------------------------------------------------------------------------
    */

    const data = await res.json()

    /*
    |--------------------------------------------------------------------------
    | VALIDATE ARRAY
    |--------------------------------------------------------------------------
    */

    if (!Array.isArray(data)) {

      console.error(
        'Invalid API Response:',
        data,
      )

      return []
    }

    /*
    |--------------------------------------------------------------------------
    | MAP RESPONSE
    |--------------------------------------------------------------------------
    */

    return data.map((item: any) => ({

      layout_channel_id:
        Number(item.layout_channel_id) || 0,

      layout_id:
        Number(item.layout_id) || 0,

      host:
        item.host || '',

      port:
        Number(item.port) || 0,

      channel_number:
        Number(item.channel_number) || 0,

      channel_index:
        Number(item.channel_index) || 0,

      name:
        item.name || 'Unknown',

      value:
        item.value || '0',

      top:
        Number(item.top) || 0,

      left:
        Number(item.left) || 0,

      width:
        Number(item.width) || 100,

      height:
        Number(item.height) || 80,

      status:
        item.status || 'inactive',

      color:
        item.color || '#BFE58C',
    }))

  } catch (err) {

    console.error(
      'Failed to Fetch Sensor Data:',
      err,
    )

    return []
  }
}
