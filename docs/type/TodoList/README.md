[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / TodoList

# TodoList

Represents a todo list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/TodoList/](https://tl.liveproto.dev/type/TodoList/)
* Telegram docs : [core.telegram.org/type/TodoList](https://core.telegram.org/type/TodoList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`todoList`](../../constructor/todoList/README.md) | `#49b92a26` | Represents a todo list |

## Signature

```tl
todoList#49b92a26 flags:# others_can_append:flags.0?true others_can_complete:flags.1?true title:TextWithEntities list:Vector<TodoItem> = TodoList;
```

## Used by

### Contained in 2

[`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Added
