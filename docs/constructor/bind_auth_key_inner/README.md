[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / bind\_auth\_key\_inner

# bind\_auth\_key\_inner

```tl
bind_auth_key_inner#75a3f765 nonce:long temp_auth_key_id:long perm_auth_key_id:long temp_session_id:long expires_at:int = BindAuthKeyInner;
```

* ID : `#75a3f765`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/bind\_auth\_key\_inner/](https://tl.liveproto.dev/constructor/bind_auth_key_inner/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `nonce` | `long` | Required |  |
| `temp_auth_key_id` | `long` | Required |  |
| `perm_auth_key_id` | `long` | Required |  |
| `temp_session_id` | `long` | Required |  |
| `expires_at` | `int` | Required |  |

## Type

[`BindAuthKeyInner`](../../type/BindAuthKeyInner/README.md)

## Related

[`destroy_auth_key_fail`](../../constructor/destroy_auth_key_fail/README.md) , [`destroy_auth_key_none`](../../constructor/destroy_auth_key_none/README.md) , [`destroy_auth_key_ok`](../../constructor/destroy_auth_key_ok/README.md) , [`client_DH_inner_data`](../../constructor/client_DH_inner_data/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`server_DH_inner_data`](../../constructor/server_DH_inner_data/README.md) , [`p_q_inner_data_dc`](../../constructor/p_q_inner_data_dc/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
* [Layer 102](../../layer/102/README.md) : Removed
* [Layer 101](../../layer/101/README.md) : Added
