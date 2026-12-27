[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / server\_DH\_inner\_data

# server\_DH\_inner\_data

```tl
server_DH_inner_data#b5890dba nonce:int128 server_nonce:int128 g:int dh_prime:string g_a:string server_time:int = Server_DH_inner_data;
```

* ID : `#b5890dba`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/server\_DH\_inner\_data/](https://tl.liveproto.dev/constructor/server_DH_inner_data/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `int128` | Required |  |
| `server_nonce` | `int128` | Required |  |
| `g` | `int` | Required |  |
| `dh_prime` | `string` | Required |  |
| `g_a` | `string` | Required |  |
| `server_time` | `int` | Required |  |

## Type

[`Server_DH_inner_data`](../../type/Server_DH_inner_data/README.md)

## Related

[`client_DH_inner_data`](../../constructor/client_DH_inner_data/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`server_DH_params_ok`](../../constructor/server_DH_params_ok/README.md) , [`p_q_inner_data_dc`](../../constructor/p_q_inner_data_dc/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) , [`p_q_inner_data_temp_dc`](../../constructor/p_q_inner_data_temp_dc/README.md) , [`bad_server_salt`](../../constructor/bad_server_salt/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
