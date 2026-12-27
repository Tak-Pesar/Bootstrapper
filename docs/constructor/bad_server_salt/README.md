[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / bad\_server\_salt

# bad\_server\_salt

```tl
bad_server_salt#edab447b bad_msg_id:long bad_msg_seqno:int error_code:int new_server_salt:long = BadMsgNotification;
```

* ID : `#edab447b`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/bad\_server\_salt/](https://tl.liveproto.dev/constructor/bad_server_salt/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bad_msg_id` | `long` | Required |  |
| `bad_msg_seqno` | `int` | Required |  |
| `error_code` | `int` | Required |  |
| `new_server_salt` | `long` | Required |  |

## Type

[`BadMsgNotification`](../../type/BadMsgNotification/README.md)

Other constructors of this type : [`bad_msg_notification`](../../constructor/bad_msg_notification/README.md)

## Related

[`future_salt`](../../constructor/future_salt/README.md) , [`future_salts`](../../constructor/future_salts/README.md) , [`bad_msg_notification`](../../constructor/bad_msg_notification/README.md) , [`server_DH_inner_data`](../../constructor/server_DH_inner_data/README.md) , [`server_DH_params_fail`](../../constructor/server_DH_params_fail/README.md) , [`server_DH_params_ok`](../../constructor/server_DH_params_ok/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
