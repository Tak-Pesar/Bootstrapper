[Overview](../../README.md) / [Methods](../../methods.md) / [mtproto](../../methods.md#mtproto) / set\_client\_DH\_params

# set\_client\_DH\_params

```tl
set_client_DH_params#f5045f1f nonce:int128 server_nonce:int128 encrypted_data:string = Set_client_DH_params_answer;
```

* ID : `#f5045f1f`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/method/set\_client\_DH\_params/](https://tl.liveproto.dev/method/set_client_DH_params/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `int128` | Required |  |
| `server_nonce` | `int128` | Required |  |
| `encrypted_data` | `string` | Required |  |

## Result

[`Set_client_DH_params_answer`](../../type/Set_client_DH_params_answer/README.md)

Constructors that can be returned : [`dh_gen_ok`](../../constructor/dh_gen_ok/README.md) , [`dh_gen_retry`](../../constructor/dh_gen_retry/README.md) , [`dh_gen_fail`](../../constructor/dh_gen_fail/README.md)

## Related

[`req_DH_params`](../../method/req_DH_params/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
