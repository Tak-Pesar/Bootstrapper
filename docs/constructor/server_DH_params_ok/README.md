[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / server\_DH\_params\_ok

# server\_DH\_params\_ok

```tl
server_DH_params_ok#d0e8075c nonce:int128 server_nonce:int128 encrypted_answer:string = Server_DH_Params;
```

* ID : `#d0e8075c`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/server\_DH\_params\_ok/](https://tl.liveproto.dev/constructor/server_DH_params_ok/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `int128` | Required |  |
| `server_nonce` | `int128` | Required |  |
| `encrypted_answer` | `string` | Required |  |

## Type

[`Server_DH_Params`](../../type/Server_DH_Params/README.md)

Other constructors of this type : [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md)

## Related

[`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`dh_gen_ok`](../../constructor/dh_gen_ok/README.md) , [`server_DH_inner_data`](../../constructor/server_DH_inner_data/README.md) , [`bad_server_salt`](../../constructor/bad_server_salt/README.md) , [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`dh_gen_fail`](../../constructor/dh_gen_fail/README.md) , [`dh_gen_retry`](../../constructor/dh_gen_retry/README.md) , [`client_DH_inner_data`](../../constructor/client_DH_inner_data/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
