[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / RpcDropAnswer

# RpcDropAnswer

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/RpcDropAnswer/](https://tl.liveproto.dev/type/RpcDropAnswer/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`rpc_answer_unknown`](../../constructor/rpc_answer_unknown/README.md) | `#5e2ad36e` |  |
| [`rpc_answer_dropped_running`](../../constructor/rpc_answer_dropped_running/README.md) | `#cd78e586` |  |
| [`rpc_answer_dropped`](../../constructor/rpc_answer_dropped/README.md) | `#a43ad8b7` |  |

## Signature

```tl
rpc_answer_unknown#5e2ad36e = RpcDropAnswer;
rpc_answer_dropped_running#cd78e586 = RpcDropAnswer;
rpc_answer_dropped#a43ad8b7 msg_id:long seq_no:int bytes:int = RpcDropAnswer;
```

## Used by

### Returned by 1

[`rpc_drop_answer`](../../method/rpc_drop_answer/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
