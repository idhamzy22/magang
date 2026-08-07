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
| EMAIL LIST
|--------------------------------------------------------------------------
*/

export async function getEmailList() {

  const res = await fetch(
    `${MPDI_API}/email_list.php`,
    {
      headers: defaultHeaders,
    }
  )

  if (!res.ok) {

    throw new Error(
      'Failed to fetch email list'
    )
  }

  return await res.json()
}

/*
|--------------------------------------------------------------------------
| EMAIL LOG
|--------------------------------------------------------------------------
*/

export async function getEmailLog() {

  const res = await fetch(
    `${MPDI_API}/email_log.php`,
    {
      headers: defaultHeaders,
    }
  )

  if (!res.ok) {

    throw new Error(
      'Failed to fetch email log'
    )
  }

  return await res.json()
}
