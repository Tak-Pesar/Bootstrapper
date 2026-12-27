[Overview](../../README.md) / [Methods](../../methods.md) / [mtproto](../../methods.md#mtproto) / req\_DH\_params

# req\_DH\_params

```tl
req_DH_params#d712e4be nonce:int128 server_nonce:int128 p:string q:string public_key_fingerprint:long encrypted_data:string = Server_DH_Params;
```

* ID : `#d712e4be`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/method/req\_DH\_params/](https://tl.liveproto.dev/method/req_DH_params/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `int128` | Required |  |
| `server_nonce` | `int128` | Required |  |
| `p` | `string` | Required |  |
| `q` | `string` | Required |  |
| `public_key_fingerprint` | `long` | Required |  |
| `encrypted_data` | `string` | Required |  |

## Result

[`Server_DH_Params`](../../type/Server_DH_Params/README.md)

Constructors that can be returned : [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`server_DH_params_ok`](../../constructor/server_DH_params_ok/README.md)

## Related

[`set_client_DH_params`](../../method/set_client_DH_params/README.md) , [`req_pq`](../../method/req_pq/README.md) , [`req_pq_multi`](../../method/req_pq_multi/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
