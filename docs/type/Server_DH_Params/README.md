[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / Server\_DH\_Params

# Server\_DH\_Params

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/Server\_DH\_Params/](https://tl.liveproto.dev/type/Server_DH_Params/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) | `#79cb045d` |  |
| [`server_DH_params_ok`](../../constructor/server_DH_params_ok/README.md) | `#d0e8075c` |  |

## Signature

```tl
server_DH_params_fail#79cb045d nonce:int128 server_nonce:int128 new_nonce_hash:int128 = Server_DH_Params;
server_DH_params_ok#d0e8075c nonce:int128 server_nonce:int128 encrypted_answer:string = Server_DH_Params;
```

## Used by

### Returned by 1

[`req_DH_params`](../../method/req_DH_params/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
