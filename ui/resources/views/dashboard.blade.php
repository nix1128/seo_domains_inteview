<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>

        body {
            font-family: Arial;
            margin: 40px;
        }

        .container {
            display: flex;
            gap: 40px;
        }

        .left {
            width: 50%;
        }

        .right {
            width: 50%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th,
        td {
            padding: 10px;
        }

        textarea {
            width: 100%;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

    </style>
</head>
<body>

<h1>Content Update</h1>

@if ($errors->any())

    <div class="error">

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="container">

    <!-- LEFT -->

    <div class="left">

        <h2>Domains</h2>

        <form
            method="POST"
            action="/send-content"
        >

            @csrf

            <table>

<thead>
    <tr>
        <th>Select</th>

        <th>ID</th>

        <th>Domain</th>

        <th>Content</th>

        <th>Title</th>

        <th>Network</th>
    </tr>
</thead>

<tbody>

@foreach($domains as $domain)

    <tr>

        <td>
            <input
                type="checkbox"
                name="domains[]"
                value="{{ $domain['network'] }}|{{ $domain['id'] }}|{{ $domain['domain'] }}"
            >
        </td>

        <td>
            {{ $domain['id'] }}
        </td>

        <td>
            {{ $domain['domain'] }}
        </td>

        <td>
@if(!empty($domain['contents']))

    {{ $domain['contents'][0]['content'] }}

@else

    No content

@endif
        </td>

                <td>
@if(!empty($domain['contents'][0]['title']))

    <strong>
        {{ $domain['contents'][0]['title'] }}
    </strong>

@else

    No content

@endif
        </td>

        <td>
            network_{{ $domain['network'] }}
        </td>

    </tr>

@endforeach

</tbody>

            </table>

    </div>

    <!-- RIGHT -->

    <div class="right">

        <h2>Content</h2>

        <div>

            <input
                type="text"
                name="title"
                placeholder="Title"
                style="width:100%; padding:10px;"
            >

        </div>

        <br>

        <div>

            <textarea
                name="content"
                rows="12"
                placeholder="Content..."
            ></textarea>

        </div>

        <br>

        <button type="submit">
            Send
        </button>

        </form>

        @if(session('results'))

            <hr>

            <h2>Results</h2>

            @foreach(session('results') as $result)

            
                <div>

                    <strong>
                        Domain Name:
                        {{ $result['domain_name'] }}
                    </strong>

                    |

                                        <strong>
                        Domain ID:
                        {{ $result['domain_id'] }}
                    </strong>
                    |

                    Network:
                    {{ $result['network'] }}

                    |

                    @if($result['success'])

                        <span class="success">
                            SUCCESS
                        </span>

                    @else

                        <span class="error">

                            ERROR:

                            {{ $result['response']['message'] ?? 'Unknown error' }}

                        </span>

                    @endif

                </div>

                <br>

            @endforeach

        @endif

    </div>

</div>

</body>
</html>