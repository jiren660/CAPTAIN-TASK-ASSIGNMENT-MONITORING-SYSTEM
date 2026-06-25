import io

path = 'c:/Users/Admin/CAPTAIN/resources/views/tasks/index.blade.php'
with io.open(path, 'r', encoding='utf-8') as f:
    content = f.read()

target = '''                                     <a href="{{ route('tasks.edit', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit">'''

replacement = '''                                     @if($task->status !== 'Done')
                                     <button type="button" 
                                             @click="updateTaskField('{{ $task->getRouteKey() }}', 'status', 'Done').then(() => { reloadTasksList(); })"
                                             class="p-1 rounded-lg text-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition-colors" 
                                             title="Mark as Done">
                                         <i class='bx bx-check-circle text-base'></i>
                                     </button>
                                     @endif
                                     <a href="{{ route('tasks.edit', $task) }}" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit">'''

if target in content:
    content = content.replace(target, replacement, 1)
    with io.open(path, 'w', encoding='utf-8', newline='') as f:
        f.write(content)
    print("Success")
else:
    print("Target not found")
