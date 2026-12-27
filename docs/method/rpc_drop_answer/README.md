[Overview](../../README.md) / [Methods](../../methods.md) / [mtproto](../../methods.md#mtproto) / rpc\_drop\_answer

# rpc\_drop\_answer

```tl
rpc_drop_answer#58e4a740 req_msg_id:long = RpcDropAnswer;
```

* ID : `#58e4a740`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/method/rpc\_drop\_answer/](https://tl.liveproto.dev/method/rpc_drop_answer/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `req_msg_id` | `long` | Required |  |

## Result

[`RpcDropAnswer`](../../type/RpcDropAnswer/README.md)

Constructors that can be returned : [`rpc_answer_unknown`](../../constructor/rpc_answer_unknown/README.md) , [`rpc_answer_dropped_running`](../../constructor/rpc_answer_dropped_running/README.md) , [`rpc_answer_dropped`](../../constructor/rpc_answer_dropped/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
