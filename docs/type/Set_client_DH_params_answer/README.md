[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / Set\_client\_DH\_params\_answer

# Set\_client\_DH\_params\_answer

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/Set\_client\_DH\_params\_answer/](https://tl.liveproto.dev/type/Set_client_DH_params_answer/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`dh_gen_ok`](../../constructor/dh_gen_ok/README.md) | `#3bcbf734` |  |
| [`dh_gen_retry`](../../constructor/dh_gen_retry/README.md) | `#46dc1fb9` |  |
| [`dh_gen_fail`](../../constructor/dh_gen_fail/README.md) | `#a69dae02` |  |

## Signature

```tl
dh_gen_ok#3bcbf734 nonce:int128 server_nonce:int128 new_nonce_hash1:int128 = Set_client_DH_params_answer;
dh_gen_retry#46dc1fb9 nonce:int128 server_nonce:int128 new_nonce_hash2:int128 = Set_client_DH_params_answer;
dh_gen_fail#a69dae02 nonce:int128 server_nonce:int128 new_nonce_hash3:int128 = Set_client_DH_params_answer;
```

## Used by

### Returned by 1

[`set_client_DH_params`](../../method/set_client_DH_params/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
