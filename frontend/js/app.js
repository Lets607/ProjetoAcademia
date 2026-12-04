
const content = document.getElementById('content');
const pageTitle = document.getElementById('page-title');

const pages = {
    inicio: {
        title: 'Visão geral',
        subtitle: 'Acompanhe o desempenho da rede AXIS.',
        render: () => `
            <div class="page-heading">
                <h2>Visão geral</h2>
                <p>Bem-vindo ao painel administrativo AXIS.</p>
            </div>

            <div class="stats-grid">
                <article class="stat-card">
                    <div class="stat-icon"><i data-lucide="users"></i></div>
                    <span>Alunos cadastrados</span>
                    <strong>--</strong>
                    <small>Dados aguardando integração</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon"><i data-lucide="dumbbell"></i></div>
                    <span>Professores</span>
                    <strong>--</strong>
                    <small>Dados aguardando integração</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon"><i data-lucide="building-2"></i></div>
                    <span>Unidades</span>
                    <strong>3</strong>
                    <small>Unidades previstas no projeto</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon"><i data-lucide="wallet"></i></div>
                    <span>Receita mensal</span>
                    <strong>--</strong>
                    <small>Dados aguardando integração</small>
                </article>
            </div>

            <div class="dashboard-grid">
                <section class="panel">
                    <div class="panel-heading">
                        <h3>Desempenho da academia</h3>
                        <span>Visão geral</span>
                    </div>
                    <div class="chart-placeholder">
                        <i data-lucide="chart-no-axes-combined"></i>
                        <p>Gráfico de desempenho</p>
                        <small>Será alimentado pelos dados do sistema.</small>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <h3>Acesso rápido</h3>
                    </div>

                    <div class="quick-actions">
                        <button onclick="navigateTo('cadastro')">
                            <i data-lucide="plus-circle"></i>
                            Novo cadastro
                        </button>

                        <button onclick="navigateTo('gestao')">
                            <i data-lucide="users"></i>
                            Gestão de alunos
                        </button>

                        <button onclick="navigateTo('financeiro')">
                            <i data-lucide="wallet"></i>
                            Controle financeiro
                        </button>

                        <button onclick="navigateTo('agenda')">
                            <i data-lucide="calendar"></i>
                            Consultar agenda
                        </button>
                    </div>
                </section>
            </div>
        `

        
    },

    cadastro: {
        title: 'Cadastro',
        subtitle: 'Gerencie os cadastros da rede.',
        render: () => `
            <div class="page-heading">
                <h2>Cadastro</h2>
                <p>Escolha o que deseja cadastrar.</p>
            </div>
            <div class="module-grid">
                ${moduleCard('building-2', 'Unidades', 'Gerenciar unidades', 'unidades')}
                ${moduleCard('dumbbell', 'Modalidades', 'Gerenciar modalidades', 'modalidades')}
                ${moduleCard('user-round', 'Professores', 'Gerenciar professores', 'professores')}
            </div>
        `
    },

    gestao: {
        title: 'Gestão',
        subtitle: 'Gerencie alunos e planos.',
        render: () => `
            <div class="page-heading">
                <h2>Gestão</h2>
                <p>Administre os alunos, contratos e planos.</p>
            </div>
            <div class="module-grid">
                ${moduleCard('users', 'Alunos', 'Cadastro e acompanhamento', 'alunos')}
                ${moduleCard('file-text', 'Contratos', 'Gerenciar contratos', 'contratos')}
                ${moduleCard('tags', 'Planos e preços', 'Gerenciar planos', 'planos')}
            </div>
        `
    },

    financeiro: {
        title: 'Financeiro',
        subtitle: 'Acompanhe as movimentações financeiras.',
        render: () => modulePlaceholder('Controle financeiro', 'Entradas, saídas, receitas, despesas e inadimplência.')
    },

    agenda: {
        title: 'Agenda',
        subtitle: 'Organize professores e salas.',
        render: () => modulePlaceholder('Agenda', 'Consulte os horários dos professores e a ocupação das salas.')
    },

    turmas: {
        title: 'Turmas',
        subtitle: 'Acompanhe a capacidade das aulas.',
        render: () => modulePlaceholder('Controle de turmas', 'Consulte modalidades, professores, horários e capacidade máxima.')
    },

    relatorios: {
        title: 'Relatórios',
        subtitle: 'Indicadores gerenciais da rede.',
        render: () => modulePlaceholder('Relatórios gerenciais', 'Consulte informações financeiras, matrículas e desempenho.')
    },

    franquias: {
        title: 'Franquias',
        subtitle: 'Acompanhe as unidades da rede.',
        render: () => modulePlaceholder('Controle de franquias', 'Consulte informações financeiras e operacionais de cada unidade.')
    },

    unidades: {
        title: 'Unidades',
        subtitle: 'Gerencie as unidades da rede.',
        render: () => renderUnidades()
    },

    modalidades: {
    title: 'Modalidades',
    subtitle: 'Gerencie as modalidades oferecidas pela academia.',
    render: () => renderModalidades()
    },

    professores: {
    title: 'Professores',
    subtitle: 'Gerencie os professores da academia.',
    render: () => renderProfessores()
    },


    alunos: {
        title: 'Alunos',
        subtitle: 'Gerencie os alunos da academia.',
        render: () => renderAlunos()
    },

    agenda: {
    title: 'Agenda',
    subtitle: 'Acompanhe as aulas e os agendamentos.',
    render: () => renderAgenda()
    },

    contratos: {
    title: 'Contratos',
    subtitle: 'Consulte os contratos dos alunos.',
    render: () => renderContratos()
    },

    planos: {
    title: 'Planos e preços',
    subtitle: 'Consulte os planos oferecidos pela academia.',
    render: () => renderPlanos()    
    },

    financeiro: {
        title: 'Financeiro',
        subtitle: 'Acompanhe os indicadores financeiros da rede AXIS.',
        render: () => renderFinanceiro()
    },

    turmas: {
        title: 'Turmas',
        subtitle: 'Consulte as turmas disponíveis na rede AXIS.',
        render: () => renderTurmas()
    },

    relatorios: {
    title: 'Relatórios gerenciais',
    subtitle: 'Acompanhe os indicadores e o desempenho da rede AXIS.',
    render: () => renderRelatorios()
    },

    franquias: {
    title: 'Franquias',
    subtitle: 'Acompanhe as unidades da rede AXIS.',
    render: () => renderFranquias()
    },

};

function moduleCard(icon, title, description, page) {
    return `
        <button class="module-card" onclick="navigateTo('${page}')">
            <div class="module-icon"><i data-lucide="${icon}"></i></div>
            <h3>${title}</h3>
            <p>${description}</p>
            <span>Ver módulo →</span>
        </button>
    `;
}

function modulePlaceholder(title, description) {
    return `
        <div class="page-heading">
            <h2>${title}</h2>
            <p>${description}</p>
        </div>

        <section class="panel empty-state">
            <i data-lucide="construction"></i>
            <h3>Área em desenvolvimento</h3>
            <p>Esta tela será implementada na próxima etapa.</p>
        </section>
    `;

}

function renderModalidades() {
    return `
        <div class="page-heading">
            <h2>Modalidades</h2>
            <p>Cadastre e consulte as modalidades oferecidas pela academia.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Nova modalidade</h3>
            </div>

            <form id="form-modalidade" class="form-grid">

                <div class="form-group">
                    <label for="nome-modalidade">Nome *</label>
                    <input
                        type="text"
                        id="nome-modalidade"
                        name="nome"
                        placeholder="Ex.: Pilates"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="descricao-modalidade">Descrição</label>
                    <textarea
                        id="descricao-modalidade"
                        name="descricao"
                        placeholder="Descreva a modalidade"
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="beneficios-modalidade">Benefícios</label>
                    <textarea
                        id="beneficios-modalidade"
                        name="beneficios"
                        placeholder="Quais são os benefícios?"
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="requisitos-modalidade">Requisitos</label>
                    <textarea
                        id="requisitos-modalidade"
                        name="requisitos"
                        placeholder="Existem requisitos para participar?"
                    ></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-button">
                        Cadastrar modalidade
                    </button>
                </div>

                <p id="mensagem-modalidade" role="status"></p>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Modalidades cadastradas</h3>
                <span id="total-modalidades">Consultando...</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Benefícios</th>
                            <th>Requisitos</th>
                        </tr>
                    </thead>

                    <tbody id="lista-modalidades">
                        <tr>
                            <td colspan="4" class="empty-table">
                                Carregando modalidades...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    `;
}


function renderProfessores() {
    return `
        <div class="page-heading">
            <h2>Professores</h2>
            <p>Cadastre e consulte os professores da academia.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Novo professor</h3>
            </div>

            <form id="form-professor" class="form-grid">

                <div class="form-group">
                    <label for="nome-professor">Nome completo *</label>
                    <input
                        type="text"
                        id="nome-professor"
                        name="nome"
                        placeholder="Digite o nome do professor"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-button">
                        Cadastrar professor
                    </button>
                </div>

                <p id="mensagem-professor" role="status"></p>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Professores cadastrados</h3>
                <span id="total-professores">Consultando...</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="lista-professores">
                        <tr>
                            <td colspan="3" class="empty-table">
                                Carregando professores...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    `;
}


function renderAlunos() {
    return `
        <div class="page-heading">
            <h2>Alunos</h2>
            <p>Consulte e gerencie os alunos cadastrados na academia.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Alunos cadastrados</h3>
                <span id="total-alunos">Consultando...</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>E-mail</th>
                            <th>Data de cadastro</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="lista-alunos">
                        <tr>
                            <td colspan="4" class="empty-table">
                                Carregando alunos...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    `;
}

function renderAgenda() {
    return `
        <div class="page-heading">
            <h2>Agenda</h2>
            <p>Consulte as aulas e os agendamentos da academia.</p>
        </div>

        <section class="panel">
    <div class="panel-heading">
        <h3>Nova aula</h3>
    </div>

    <form id="form-aula" class="form-grid">

        <div class="form-group">
            <label for="modalidade-aula">ID da modalidade *</label>
            <input type="number" id="modalidade-aula"
                name="modalidade_id" min="1" required>
        </div>

        <div class="form-group">
            <label for="professor-aula">ID do professor *</label>
            <input type="number" id="professor-aula"
                name="professor_id" min="1" required>
        </div>

        <div class="form-group">
            <label for="inicio-aula">Início *</label>
            <input type="datetime-local" id="inicio-aula"
                name="inicio" required>
        </div>

        <div class="form-group">
            <label for="fim-aula">Fim *</label>
            <input type="datetime-local" id="fim-aula"
                name="fim" required>
        </div>

        <div class="form-group">
            <label for="vagas-aula">Quantidade de vagas *</label>
            <input type="number" id="vagas-aula"
                name="quantidade_vagas" min="1" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="primary-button">
                Cadastrar aula
            </button>
        </div>

        <p id="mensagem-aula" role="status"></p>

    </form>
</section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Aulas cadastradas</h3>
                <button class="primary-button" id="btn-nova-aula">
                    Nova aula
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Modalidade</th>
                            <th>Professor</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Vagas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="lista-aulas">
                        <tr>
                            <td colspan="6" class="empty-table">
                                Carregando aulas...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Agendamentos</h3>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Aula</th>
                            <th>Observações</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="lista-agendamentos">
                        <tr>
                            <td colspan="3" class="empty-table">
                                Carregando agendamentos...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    `;
}

function renderContratos() {
    return `
        <div class="page-heading">
            <h2>Contratos</h2>
            <p>Consulte os contratos e acompanhe suas situações.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Contratos cadastrados</h3>
                <span>3 contratos</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Aluno</th>
                            <th>Plano</th>
                            <th>Início</th>
                            <th>Término</th>
                            <th>Situação</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Mariana Oliveira</td>
                            <td>Premium</td>
                            <td>01/11/2026</td>
                            <td>01/11/2027</td>
                            <td>Ativo</td>
                        </tr>

                        <tr>
                            <td>Lucas Santos</td>
                            <td>Mensal</td>
                            <td>15/11/2026</td>
                            <td>15/12/2026</td>
                            <td>Ativo</td>
                        </tr>

                        <tr>
                            <td>Beatriz Costa</td>
                            <td>Trimestral</td>
                            <td>01/09/2026</td>
                            <td>01/12/2026</td>
                            <td>Encerrado</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>
    `;
}

function renderPlanos() {
    return `
        <div class="page-heading">
            <h2>Planos e preços</h2>
            <p>Conheça os planos disponíveis na rede AXIS.</p>
        </div>

        <div class="module-grid">

            <article class="panel">
                <div class="panel-heading">
                    <h3>Mensal</h3>
                </div>

                <h2>R$ 89,90</h2>
                <p>Plano com pagamento mensal.</p>

                <ul>
                    <li>Acesso à academia</li>
                    <li>Musculação</li>
                    <li>Acompanhamento de professores</li>
                </ul>
            </article>

            <article class="panel">
                <div class="panel-heading">
                    <h3>Trimestral</h3>
                </div>

                <h2>R$ 239,90</h2>
                <p>Plano com duração de três meses.</p>

                <ul>
                    <li>Acesso à academia</li>
                    <li>Musculação</li>
                    <li>Acompanhamento de professores</li>
                </ul>
            </article>

            <article class="panel">
                <div class="panel-heading">
                    <h3>Premium</h3>
                </div>

                <h2>R$ 129,90</h2>
                <p>Plano com benefícios adicionais.</p>

                <ul>
                    <li>Acesso à academia</li>
                    <li>Musculação</li>
                    <li>Aulas coletivas</li>
                    <li>Acompanhamento de professores</li>
                </ul>
            </article>

        </div>
    `;
}

function renderFinanceiro() {
    return `
        <div class="page-heading">
            <h2>Financeiro</h2>
            <p>Resumo das movimentações financeiras da academia.</p>
        </div>

        <div class="stats-grid">

            <article class="stat-card">
                <div class="stat-info">
                    <span>Receitas</span>
                    <h3>R$ 12.500,00</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Despesas</span>
                    <h3>R$ 4.200,00</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Saldo</span>
                    <h3>R$ 8.300,00</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Mensalidades pendentes</span>
                    <h3>8</h3>
                </div>
            </article>

        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Movimentações recentes</h3>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Descrição</th>
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Mensalidade - Mariana Oliveira</td>
                            <td>02/12/2026</td>
                            <td>Receita</td>
                            <td>R$ 129,90</td>
                            <td>Pago</td>
                        </tr>

                        <tr>
                            <td>Conta de energia</td>
                            <td>01/12/2026</td>
                            <td>Despesa</td>
                            <td>R$ 850,00</td>
                            <td>Pago</td>
                        </tr>

                        <tr>
                            <td>Mensalidade - Lucas Santos</td>
                            <td>01/12/2026</td>
                            <td>Receita</td>
                            <td>R$ 89,90</td>
                            <td>Pendente</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>
    `;
}

function renderTurmas() {
    return `
        <div class="page-heading">
            <h2>Turmas</h2>
            <p>Consulte as turmas e acompanhe a disponibilidade de vagas.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Turmas cadastradas</h3>
                <span>3 turmas</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Modalidade</th>
                            <th>Professor</th>
                            <th>Horário</th>
                            <th>Vagas</th>
                            <th>Situação</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Musculação</td>
                            <td>João Mendes</td>
                            <td>Segunda e quarta, 08h às 09h</td>
                            <td>10 / 15</td>
                            <td>Disponível</td>
                        </tr>

                        <tr>
                            <td>Funcional</td>
                            <td>Mariana Alves</td>
                            <td>Terça e quinta, 18h às 19h</td>
                            <td>15 / 15</td>
                            <td>Lotada</td>
                        </tr>

                        <tr>
                            <td>Yoga</td>
                            <td>Carla Souza</td>
                            <td>Sexta, 09h às 10h</td>
                            <td>6 / 12</td>
                            <td>Disponível</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>
    `;
}

function renderRelatorios() {
    return `
        <div class="page-heading">
            <h2>Relatórios gerenciais</h2>
            <p>Indicadores e desempenho geral da rede AXIS.</p>
        </div>

        <div class="stats-grid">

            <article class="stat-card">
                <div class="stat-info">
                    <span>Total de alunos</span>
                    <h3>1.250</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Professores</span>
                    <h3>32</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Unidades</span>
                    <h3>3</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Aulas realizadas</span>
                    <h3>186</h3>
                </div>
            </article>

        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Desempenho mensal</h3>
            </div>

            <p>
                Área reservada para visualização do desempenho
                da academia ao longo dos meses.
            </p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mês</th>
                            <th>Alunos ativos</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr><td>Julho</td><td>980</td></tr>
                        <tr><td>Agosto</td><td>1.050</td></tr>
                        <tr><td>Setembro</td><td>1.100</td></tr>
                        <tr><td>Outubro</td><td>1.160</td></tr>
                        <tr><td>Novembro</td><td>1.200</td></tr>
                        <tr><td>Dezembro</td><td>1.250</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Indicadores gerais</h3>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Indicador</th>
                            <th>Resultado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Modalidade mais procurada</td>
                            <td>Musculação</td>
                        </tr>

                        <tr>
                            <td>Unidade com maior movimento</td>
                            <td>Unidade Centro</td>
                        </tr>

                        <tr>
                            <td>Taxa de ocupação das aulas</td>
                            <td>85%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <p class="empty-table">
            Todos os dados apresentados são fictícios e destinados
            exclusivamente à demonstração da interface.
        </p>
    `;
}

function renderFranquias() {
    return `
        <div class="page-heading">
            <h2>Franquias</h2>
            <p>Visão geral das unidades da rede AXIS.</p>
        </div>

        <div class="stats-grid">

            <article class="stat-card">
                <div class="stat-info">
                    <span>Total de unidades</span>
                    <h3>3</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Unidades ativas</span>
                    <h3>2</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-info">
                    <span>Em implantação</span>
                    <h3>1</h3>
                </div>
            </article>

        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Unidades cadastradas</h3>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Unidade</th>
                            <th>Responsável</th>
                            <th>Alunos</th>
                            <th>Situação</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>AXIS Centro</td>
                            <td>Responsável demonstrativo</td>
                            <td>520</td>
                            <td><span class="status active">Ativa</span></td>
                        </tr>

                        <tr>
                            <td>AXIS Norte</td>
                            <td>Responsável demonstrativo</td>
                            <td>380</td>
                            <td><span class="status active">Ativa</span></td>
                        </tr>

                        <tr>
                            <td>AXIS Sul</td>
                            <td>Não definido</td>
                            <td>--</td>
                            <td><span class="status pending">Em implantação</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <p class="empty-table">
            Os dados apresentados são fictícios e destinados
            exclusivamente à demonstração da interface.
        </p>
    `;
}



const API_URL = '/ProjetoAcademia'; ////////DEVE SER TROCADO PARA O ENDEREÇO DA API DO BANCO///////////

async function carregarModalidades() {
    const lista = document.getElementById('lista-modalidades');
    const total = document.getElementById('total-modalidades');

    if (!lista || !total) return;

    try {
        const resposta = await fetch(`${API_URL}/modalidades`);

        if (!resposta.ok) {
            throw new Error('Não foi possível consultar as modalidades.');
        }

        const dados = await resposta.json();

        if (!dados.sucesso) {
            throw new Error(dados.erro || 'Erro ao consultar modalidades.');
        }

        const modalidades = dados.modalidades || [];

        total.textContent = `${modalidades.length} registros`;

        if (modalidades.length === 0) {
            lista.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-table">
                        Nenhuma modalidade retornada pelo servidor.
                    </td>
                </tr>
            `;
            return;
        }

        lista.innerHTML = modalidades.map(modalidade => `
            <tr>
                <td>${escaparHTML(modalidade.nome)}</td>
                <td>${escaparHTML(modalidade.descricao)}</td>
                <td>${escaparHTML(modalidade.beneficios)}</td>
                <td>${escaparHTML(modalidade.requisitos)}</td>
            </tr>
        `).join('');

    } catch (erro) {
        total.textContent = 'Erro na consulta';

        lista.innerHTML = `
            <tr>
                <td colspan="4" class="empty-table">
                    ${escaparHTML(erro.message)}
                </td>
            </tr>
        `;
    }
}


async function carregarProfessores() {
    const lista = document.getElementById('lista-professores');
    const total = document.getElementById('total-professores');

    if (!lista || !total) return;

    try {
        const resposta = await fetch(`${API_URL}/professores`);

        if (!resposta.ok) {
            throw new Error('Não foi possível consultar os professores.');
        }

        const dados = await resposta.json();

        if (!dados.sucesso) {
            throw new Error(dados.erro || 'Erro ao consultar professores.');
        }

        const professores = dados.professores || [];

        total.textContent = `${professores.length} registros`;

        if (professores.length === 0) {
            lista.innerHTML = `
                <tr>
                    <td colspan="3" class="empty-table">
                        Nenhum professor cadastrado.
                    </td>
                </tr>
            `;
            return;
        }

        lista.innerHTML = professores.map(professor => `
            <tr>
                <td>${escaparHTML(professor.nome)}</td>
                <td>
                    ${professor.status
                        ? 'Ativo'
                        : 'Inativo'}
                </td>
                <td>
                    <button
                        type="button"
                        class="secondary-button"
                        onclick="editarProfessor(${Number(professor.id)})">
                        Editar
                    </button>

                    <button
                        type="button"
                        class="secondary-button"
                        onclick="desativarProfessor(${Number(professor.id)})">
                        Desativar
                    </button>
                </td>
            </tr>
        `).join('');

    } catch (erro) {
        total.textContent = 'Erro na consulta';

        lista.innerHTML = `
            <tr>
                <td colspan="3" class="empty-table">
                    ${escaparHTML(erro.message)}
                </td>
            </tr>
        `;
    }
}


async function carregarAlunos() {
    const lista = document.getElementById('lista-alunos');
    const total = document.getElementById('total-alunos');

    if (!lista || !total) return;

    try {
        const resposta = await fetch(
            `${API_URL}/usuarios?tipo_usuario=aluno`
        );

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(
                dados.erro || dados.mensagem ||
                'Não foi possível consultar os alunos.'
            );
        }

        const alunos = dados.usuarios || [];

        total.textContent = `${alunos.length} registros`;

        if (alunos.length === 0) {
            lista.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-table">
                        Nenhum aluno encontrado.
                    </td>
                </tr>
            `;
            return;
        }

        lista.innerHTML = alunos.map(aluno => `
            <tr>
                <td>${escaparHTML(aluno.email)}</td>
                <td>${escaparHTML(aluno.data_cadastro)}</td>
                <td>${aluno.status ? 'Ativo' : 'Inativo'}</td>
                <td>
                    <span>Em desenvolvimento</span>
                </td>
            </tr>
        `).join('');

    } catch (erro) {
        total.textContent = 'Erro na consulta';

        lista.innerHTML = `
            <tr>
                <td colspan="4" class="empty-table">
                    ${escaparHTML(erro.message)}
                </td>
            </tr>
        `;
    }
}

async function carregarAulas() {

    const lista = document.getElementById('lista-aulas');

    if (!lista) return;

    try {

        const resposta = await fetch(`${API_URL}/aulas`);
        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(
                dados.erro || dados.mensagem || 'Não foi possível consultar as aulas.'
            );
        }

        const aulas = dados.aulas || [];

        if (aulas.length === 0) {
            lista.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-table">
                        Nenhuma aula cadastrada.
                    </td>
                </tr>
            `;
            return;
        }

        lista.innerHTML = aulas.map(aula => `
            <tr>
                <td>${escaparHTML(aula.modalidade)}</td>
                <td>${escaparHTML(aula.professor)}</td>
                <td>${escaparHTML(aula.inicio)}</td>
                <td>${escaparHTML(aula.fim)}</td>
                <td>${escaparHTML(aula.quantidade_vagas)}</td>
                <td>${escaparHTML(aula.status)}</td>
            </tr>
        `).join('');

    } catch (erro) {

        lista.innerHTML = `
            <tr>
                <td colspan="6" class="empty-table">
                    Não foi possível carregar as aulas.
                </td>
            </tr>
        `;

        console.error('Erro ao carregar aulas:', erro);
    }
}

async function carregarAgendamentos() {

    const lista = document.getElementById('lista-agendamentos');

    if (!lista) return;

    try {

        const resposta = await fetch(`${API_URL}/agendamentos`);
        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {
            throw new Error(
                dados.erro || dados.mensagem ||
                'Não foi possível consultar os agendamentos.'
            );
        }

        const agendamentos = dados.agendamentos || [];

        if (agendamentos.length === 0) {
            lista.innerHTML = `
                <tr>
                    <td colspan="3" class="empty-table">
                        Nenhum agendamento encontrado.
                    </td>
                </tr>
            `;
            return;
        }

        lista.innerHTML = agendamentos.map(agendamento => `
            <tr>
                <td>Aula #${escaparHTML(agendamento.aula_id)}</td>
                <td>${escaparHTML(agendamento.observacoes || '—')}</td>
                <td>${escaparHTML(agendamento.status)}</td>
            </tr>
        `).join('');

    } catch (erro) {

        lista.innerHTML = `
            <tr>
                <td colspan="3" class="empty-table">
                    Não foi possível carregar os agendamentos.
                </td>
            </tr>
        `;

        console.error('Erro ao carregar agendamentos:', erro);
    }
}



function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caractere => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[caractere]);
}

function navigateTo(page) {
    const selectedPage = pages[page];

    if (!selectedPage) {
        content.innerHTML = modulePlaceholder(
            'Módulo',
            'Esta funcionalidade está sendo preparada.'
        );
        return;
    }

    content.innerHTML = selectedPage.render();
    pageTitle.textContent = selectedPage.title;

    document.querySelectorAll('.menu-item').forEach(button => {
        button.classList.toggle(
            'active',
            button.dataset.page === page
        );
    });

    if (window.lucide) {
        lucide.createIcons();
    }

    if (page === 'modalidades') {
    carregarModalidades();
    }

    if (page === 'professores') {
    carregarProfessores();
    }

    if (page === 'alunos') {
    carregarAlunos();
    }

    if (page === 'agenda') {
         carregarAulas();
        carregarAgendamentos();
    }
}

document.querySelectorAll('.menu-item').forEach(button => {
    button.addEventListener('click', () => {
        navigateTo(button.dataset.page);
    });
});

document.getElementById('menu-toggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});



content.addEventListener('submit', async function(event) {

    event.preventDefault();

    const formulario = event.target;

    // CADASTRO DE PROFESSORES
    if (formulario.id === 'form-professor') {

        const mensagem = document.getElementById('mensagem-professor');

        const dados = {
            nome: formulario.elements['nome'].value.trim()
        };

        mensagem.textContent = 'Enviando dados...';

        try {
            const resposta = await fetch(`${API_URL}/professores`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dados)
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(
                    resultado.erro || 'Não foi possível cadastrar o professor.'
                );
            }

            mensagem.textContent =
                'Professor recebido e validado pelo backend. Ainda não foi salvo no banco de dados.';

            formulario.reset();

        } catch (erro) {
            mensagem.textContent = erro.message;
        }

        return;
    }

    // CADASTRO DE MODALIDADES
    if (formulario.id !== 'form-modalidade') return;

    const mensagem = document.getElementById('mensagem-modalidade');

    const dados = {
        nome: formulario.elements['nome'].value.trim(),
        descricao: formulario.elements['descricao'].value.trim(),
        beneficios: formulario.elements['beneficios'].value.trim(),
        requisitos: formulario.elements['requisitos'].value.trim()
    };

    mensagem.textContent = 'Enviando dados...';

    try {
        const resposta = await fetch(`${API_URL}/modalidades`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(
                resultado.erro || 'Não foi possível enviar os dados.'
            );
        }

        mensagem.textContent =
            'Dados recebidos e validados pelo backend. Atenção: ainda não foram salvos no banco de dados.';

        formulario.reset();

    } catch (erro) {
        mensagem.textContent = erro.message;
    }

        //Formulario agendamento
    if (formulario.id === 'form-aula') {

        const mensagem = document.getElementById('mensagem-aula');

        const dados = {
            modalidade_id: Number(formulario.modalidade_id.value),
            professor_id: Number(formulario.professor_id.value),
            inicio: formulario.inicio.value,
            fim: formulario.fim.value,
            quantidade_vagas: Number(formulario.quantidade_vagas.value)
        };

        try {

            const resposta = await fetch(`${API_URL}/aulas`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dados)
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(
                    resultado.erro || 'Não foi possível cadastrar a aula.'
                );
            }

            mensagem.textContent = 'Dados da aula recebidos e validados!';
            mensagem.style.color = 'green';

            formulario.reset();

        } catch (erro) {

            mensagem.textContent = erro.message;
            mensagem.style.color = 'red';

        }
    }
});


navigateTo('inicio');


let unidades = [];

function renderUnidades() {
    return `
        <div class="page-heading">
            <h2>Unidades</h2>
            <p>Cadastre e gerencie as unidades da academia.</p>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Nova unidade</h3>
            </div>

            <form id="form-unidade" class="form-grid">

                <div class="form-group">
                    <label for="nome-unidade">Nome da unidade</label>
                    <input id="nome-unidade" required
                        placeholder="Ex.: AXIS Centro">
                </div>

                <div class="form-group">
                    <label for="cidade-unidade">Cidade</label>
                    <input id="cidade-unidade" required
                        placeholder="Digite a cidade">
                </div>

                <div class="form-group">
                    <label for="bairro-unidade">Bairro</label>
                    <input id="bairro-unidade" required
                        placeholder="Digite o bairro">
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-button">
                        Cadastrar unidade
                    </button>
                </div>
            </form>
        </section>

        <section class="panel units-panel">
            <div class="panel-heading">
                <h3>Unidades cadastradas</h3>
                <span>${unidades.length} registros</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Cidade</th>
                            <th>Bairro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        ${unidades.length === 0
                            ? `<tr>
                                <td colspan="4" class="empty-table">
                                    Nenhuma unidade cadastrada.
                                </td>
                               </tr>`
                            : unidades.map((u, i) => `
                                <tr>
                                    <td>${u.nome}</td>
                                    <td>${u.cidade}</td>
                                    <td>${u.bairro}</td>
                                    <td>
                                        <button class="delete-button"
                                            data-delete="${i}">
                                            Excluir
                                        </button>
                                    </td>
                                </tr>
                            `).join('')
                        }
                    </tbody>
                </table>
            </div>
        </section>
    `;
}

// Cadastrar unidade
content.addEventListener('submit', function(event) {
    if (event.target.id !== 'form-unidade') return;

    event.preventDefault();

    const novaUnidade = {
        nome: document.getElementById('nome-unidade').value,
        cidade: document.getElementById('cidade-unidade').value,
        bairro: document.getElementById('bairro-unidade').value
    };

    unidades.push(novaUnidade);

    navigateTo('unidades');
});

// Excluir unidade
content.addEventListener('click', function(event) {
    const botao = event.target.closest('[data-delete]');

    if (!botao) return;

    const indice = Number(botao.dataset.delete);

    unidades.splice(indice, 1);

    navigateTo('unidades');
});

