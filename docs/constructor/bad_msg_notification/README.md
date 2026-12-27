[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / bad\_msg\_notification

# bad\_msg\_notification

```tl
bad_msg_notification#a7eff811 bad_msg_id:long bad_msg_seqno:int error_code:int = BadMsgNotification;
```

* ID : `#a7eff811`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/bad\_msg\_notification/](https://tl.liveproto.dev/constructor/bad_msg_notification/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bad_msg_id` | `long` | Required |  |
| `bad_msg_seqno` | `int` | Required |  |
| `error_code` | `int` | Required |  |

## Type

[`BadMsgNotification`](../../type/BadMsgNotification/README.md)

Other constructors of this type : [`bad_server_salt`](../../constructor/bad_server_salt/README.md)

## Related

[`msgs_ack`](../../constructor/msgs_ack/README.md) , [`bad_server_salt`](../../constructor/bad_server_salt/README.md) , [`msg_detailed_info`](../../constructor/msg_detailed_info/README.md) , [`msg_resend_req`](../../constructor/msg_resend_req/README.md) , [`msgs_all_info`](../../constructor/msgs_all_info/README.md) , [`msgs_state_info`](../../constructor/msgs_state_info/README.md) , [`msgs_state_req`](../../constructor/msgs_state_req/README.md) , [`msg_new_detailed_info`](../../constructor/msg_new_detailed_info/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
