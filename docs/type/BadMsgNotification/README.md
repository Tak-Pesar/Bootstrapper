[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / BadMsgNotification

# BadMsgNotification

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/BadMsgNotification/](https://tl.liveproto.dev/type/BadMsgNotification/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`bad_msg_notification`](../../constructor/bad_msg_notification/README.md) | `#a7eff811` |  |
| [`bad_server_salt`](../../constructor/bad_server_salt/README.md) | `#edab447b` |  |

## Signature

```tl
bad_msg_notification#a7eff811 bad_msg_id:long bad_msg_seqno:int error_code:int = BadMsgNotification;
bad_server_salt#edab447b bad_msg_id:long bad_msg_seqno:int error_code:int new_server_salt:long = BadMsgNotification;
```

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
