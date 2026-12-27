[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / dh\_gen\_retry

# dh\_gen\_retry

```tl
dh_gen_retry#46dc1fb9 nonce:int128 server_nonce:int128 new_nonce_hash2:int128 = Set_client_DH_params_answer;
```

* ID : `#46dc1fb9`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/dh\_gen\_retry/](https://tl.liveproto.dev/constructor/dh_gen_retry/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `int128` | Required |  |
| `server_nonce` | `int128` | Required |  |
| `new_nonce_hash2` | `int128` | Required |  |

## Type

[`Set_client_DH_params_answer`](../../type/Set_client_DH_params_answer/README.md)

Other constructors of this type : [`dh_gen_ok`](../../constructor/dh_gen_ok/README.md) , [`dh_gen_fail`](../../constructor/dh_gen_fail/README.md)

## Related

[`dh_gen_fail`](../../constructor/dh_gen_fail/README.md) , [`dh_gen_ok`](../../constructor/dh_gen_ok/README.md) , [`client_DH_inner_data`](../../constructor/client_DH_inner_data/README.md) , [`server_DH_inner_data`](../../constructor/server_DH_inner_data/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`server_DH_params_ok`](../../constructor/server_DH_params_ok/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
