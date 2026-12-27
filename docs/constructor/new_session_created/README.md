[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / new\_session\_created

# new\_session\_created

```tl
new_session_created#9ec20908 first_msg_id:long unique_id:long server_salt:long = NewSession;
```

* ID : `#9ec20908`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/new\_session\_created/](https://tl.liveproto.dev/constructor/new_session_created/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `first_msg_id` | `long` | Required |  |
| `unique_id` | `long` | Required |  |
| `server_salt` | `long` | Required |  |

## Type

[`NewSession`](../../type/NewSession/README.md)

## Related

[`destroy_session_none`](../../constructor/destroy_session_none/README.md) , [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`msg_new_detailed_info`](../../constructor/msg_new_detailed_info/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
